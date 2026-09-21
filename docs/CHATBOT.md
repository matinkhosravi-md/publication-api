# Chatbot API

The frontend calls Laravel; it must not call the private completion service directly.

## Configuration

Set the private endpoint in the Laravel environment:

```dotenv
RAG_ACTIVATED=true
CHATBOT_URL=https://private-service.example/internal/chat/completions
CHATBOT_KEY=your-static-private-service-bearer-token
CHATBOT_TIMEOUT=30

# Used only when RAG_ACTIVATED=false.
OPENAI_BASEURL=https://api.openai.com/v1
OPENAI_KEY=your-openai-compatible-service-key
OPENAI_MODEL=your-model
```

When `RAG_ACTIVATED=true` (the default), only the private RAG configuration is
used. OpenAI settings are not validated or contacted. When
`RAG_ACTIVATED=false`, only the OpenAI-compatible settings are used; the RAG
URL and key are not validated or contacted.

## Request

`POST /api/v1/users/chatbot/chat`

The request must use the existing JWT authentication (`Authorization: Bearer <token>`):

```json
{
  "prompt": "What is this book about?"
}
```

`prompt` is required and is limited to 10,000 characters. Any `reference_ids` sent by the frontend are ignored. Laravel resolves the current user's purchased/free/subscription-available product IDs from the database.

## Private service contract

When RAG is enabled, Laravel sends a server-side request to `CHATBOT_URL`:

The request includes the static server-side bearer token:

```http
Authorization: Bearer <CHATBOT_KEY>
```

```json
{
  "prompt": "What is this book about?",
  "reference_ids": [12, 34]
}
```

The private service must return:

```json
{
  "response": "..."
}
```

## OpenAI-compatible contract

When RAG is disabled, Laravel sends a standard chat-completions request to
`OPENAI_BASEURL/chat/completions`:

```json
{
  "model": "your-model",
  "messages": [
    {"role": "user", "content": "What is this book about?"}
  ]
}
```

The service must return the standard response shape:

```json
{
  "choices": [
    {"message": {"content": "..."}}
  ]
}
```

## Laravel response

Successful responses use the project's standard envelope:

```json
{
  "success": true,
  "message": "Chat response successfully",
  "data": {
    "response": "..."
  }
}
```

Chat prompts, resolved reference IDs, responses, and completion failures are stored in `chat_messages`. A private-service failure returns HTTP `502` without exposing private endpoint details.