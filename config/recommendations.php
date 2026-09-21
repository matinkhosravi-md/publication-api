<?php

return [
    'qdrant' => [
        'search_limit' => (int) env('QDRANT_SEARCH_LIMIT', 100),
    ],

    'cache' => [
        'ttl' => (int) env('RECOMMENDATIONS_CACHE_TTL', 3600),
        'key_prefix' => env('RECOMMENDATIONS_CACHE_KEY_PREFIX', 'product-recommendations'),
    ],

    'endpoint' => [
        'default_limit' => (int) env('RECOMMENDATIONS_DEFAULT_LIMIT', 5),
        'max_limit' => (int) env('RECOMMENDATIONS_MAX_LIMIT', 100),
    ],
];