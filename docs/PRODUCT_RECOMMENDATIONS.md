# Product recommendations

The API provides authenticated, content-based product recommendations using OpenAI-compatible embeddings and Qdrant.

## Environment

Add the following values to the application environment. `OPENAI_BASEURL` should point to the API root that exposes the `embeddings` endpoint; the default is `https://api.openai.com/v1`.

```dotenv
OPENAI_BASEURL=https://api.openai.com/v1
OPENAI_KEY=replace-with-your-key
OPENAI_EMBEDDING_MODEL=text-embedding-3-small

QDRANT_URL=http://127.0.0.1:6333
QDRANT_API_KEY=
QDRANT_COLLECTION=pnashr_products
QDRANT_TIMEOUT=30
QDRANT_SEARCH_LIMIT=100
```

Optional tuning values are:

```dotenv
OPENAI_TIMEOUT=30
RECOMMENDATIONS_DEFAULT_LIMIT=5
RECOMMENDATIONS_MAX_LIMIT=100
RECOMMENDATIONS_CACHE_TTL=3600
RECOMMENDATIONS_CACHE_KEY_PREFIX=product-recommendations
```

After changing configuration in a cached Laravel deployment, run:

```bash
php artisan config:clear
php artisan config:cache
```

## Revectorization

Before the endpoint can recommend products, index the products in Qdrant:

```bash
php artisan recommendations:revectorize
```

The command loads products with their publisher, publisher fields, categories, tags, creators, courses, episodes, and ratings. For each product it builds a content representation, requests an embedding, and upserts a Qdrant point whose ID is the product ID.

The point payload contains the embedding token count and reputation metadata. Reputation is the product's average rating, with rating count retained as a tie-breaker.

Large catalogs can be processed with a different batch size:

```bash
php artisan recommendations:revectorize --chunk=25
```

To intentionally delete and recreate the collection before indexing, use:

```bash
php artisan recommendations:revectorize --recreate
```

Use `--recreate` when changing embedding models or otherwise changing vector dimensions. Normal vectorization never deletes the collection. Every Qdrant operation first checks whether the configured collection exists; a missing collection is created using the dimensions returned by the configured embedding model.

The embedding text includes content-related fields such as title, description, type, book format, categories, tags, creator identity/content metadata, course and episode content, and publisher identity/content fields. It excludes ISBNs, printing/edition identifiers, price/discount data, and publisher address or financial data.

## API endpoint

```http
GET /api/v1/product/recommendations?n=5
Authorization: Bearer <jwt-token>
```

The same endpoint is available under the existing authenticated user-product namespace:

```http
GET /api/v1/users/product/recommendations?n=5
```

The `n` query parameter is optional and defaults to `5`. It must be between `1` and `RECOMMENDATIONS_MAX_LIMIT`.

The endpoint is protected by the existing `auth:api` JWT middleware. It gathers products in the user's library and products from completed orders, including products contained in purchased packages. Pending, canceled, deleted, and unrelated products are not treated as acquired.

The vectors of acquired products are retrieved from Qdrant and combined using a token-count-weighted average. The resulting favorite vector is searched against Qdrant while excluding all acquired product IDs. Search candidates are ordered by product reputation, then rating count, then vector similarity. The `n` limit is applied only after the complete candidate list has been obtained.

If the user has no acquired products, or none of those products has a vector, the endpoint returns an empty `data` list.

## Redis caching

When `CACHE_DRIVER=redis`, the untrimmed ordered candidate ID list is cached under:

```text
product-recommendations:user:{user_id}
```

The default TTL is one hour. The requested `n` is applied after reading the cached list, so different limits do not create separate recommendation vectors. Newly acquired product IDs are removed from a cached list before it is returned. File, array, and other cache drivers do not enable this recommendation cache.

## Operational notes

- Revectorization is synchronous and should be run from a worker/maintenance environment for large catalogs.
- OpenAI-compatible providers must return the standard embedding response containing `data[0].embedding`; `usage.prompt_tokens` is used for the weighted-average token count when present.
- A collection with incompatible vector dimensions must be recreated with `--recreate` after changing the embedding model.
- A Qdrant or embedding failure returns a service-unavailable response from the API rather than returning an untrusted partial recommendation response.