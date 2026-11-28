---
title: "API Reference"
---

Every response is JSON: `{"success": true, "data": ...}` on success and `{"success": false, "error": "..."}` on failure. List endpoints also include a `count`.

## Endpoints

| Method | Path | Auth | Success |
|--------|------|------|---------|
| POST | /api/register | none | 201 |
| POST | /api/login | none | 200 (returns `token`) |
| GET | /api/categories | none | 200 |
| GET | /api/categories/{id} | none | 200 |
| GET | /api/categories/{id}/tasks | none | 200 |
| GET | /api/tasks | none | 200 |
| GET | /api/tasks/{id} | none | 200 |
| POST | /api/tasks | Bearer token | 201 |
| PUT | /api/tasks/{id} | Bearer token | 200 |
| DELETE | /api/tasks/{id} | Bearer token | 200 |

Categories are read-only.

## Authentication

Register, log in, then send the token in the `Authorization` header:

```
curl -X POST /api/login -d '{"email":"seed@example.com","password":"secret123"}'
curl -X POST /api/tasks -H "Authorization: Bearer <token>" -d '{"title":"Write tests","category_id":3}'
```

## Validation rules

- `title`: non-empty string, at most 200 characters.
- `category_id`: positive integer that must exist.
- `done`: a real boolean (`true` or `false`). PUT requires `title`, `category_id` and `done`.

## Error codes

| Status | Meaning |
|--------|---------|
| 400 | Invalid id, invalid body or failed validation |
| 401 | Missing or invalid bearer token, or bad credentials |
| 404 | Task, category or route not found |
| 405 | Method not allowed |
| 409 | Email is already registered |
