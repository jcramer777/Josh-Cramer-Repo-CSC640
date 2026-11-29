---
title: "Tutorial"
weight: 1
---

# To-Do Task API, Stage 2 Tutorial

The same API as Stage 1, rebuilt with **Laravel 13 + Sanctum**, started by `run.sh` or in **Docker** by `setup.sh`. Every example below was captured from the running Stage 2 API with `curl`.

## What the API does

Tasks live in categories (Work, Personal, School). Anyone can read categories and tasks. Registered, logged-in users can create, update and delete tasks. Login returns a bearer token; the three write endpoints reject a missing or invalid token with **401**.

## Setup and run

You need PHP 8.3+ with `mbstring`, `xml`, `curl`, `mysql`, Composer, and MySQL. Docker is only needed for the container path.

**Path A: local (`run.sh`)**

```bash
git clone https://github.com/jcramer777/Josh-Cramer-Repo-CSC640.git
cd Josh-Cramer-Repo-CSC640/code/stage2
bash run.sh          # checks prerequisites, creates DB, migrates, seeds, starts on :8000
bash run.sh stop     # stops the server
```

**Path B: Docker (`setup.sh`)**

```bash
cd Josh-Cramer-Repo-CSC640/code/stage2
bash setup.sh        # builds the image, starts app + MySQL, waits until ready
docker compose down -v    # stop and reset
```

Base URL for both: `http://localhost:8000`. Seed data: user `seed@example.com`, categories 1 to 3, tasks 1 and 2.

## Test it

```bash
cd Josh-Cramer-Repo-CSC640
STAGE=stage2 BASE_URL=http://localhost:8000 bash code/tests/run_tests.sh
```

Expected: `Passed: 52   Failed: 0   Total: 52`. The same script ran against Stage 1 (port 8080), Stage 2 and Stage 2 in Docker. Results are saved in `code/tests/results/`.

## Conventions

Every response is JSON: `{"success":true,"data":...}` or `{"success":false,"error":"..."}`. List endpoints add `count`.

| Status | Meaning |
|---|---|
| 200 / 201 | OK / Created |
| 400 | Bad input (missing field, invalid value, non-numeric id, malformed JSON) |
| 401 | Missing or invalid token, or wrong login |
| 404 | Unknown resource or id |
| 405 | Method not allowed (`Allow` header included) |
| 409 | Email already registered |

## Authentication

1. Register once, then log in.
2. Copy `token` from the login response.
3. Send `Authorization: Bearer <token>` on write requests.

Sanctum stores only a SHA-256 hash of the token; passwords are bcrypt hashes. Authentication is checked before validation.

```bash
curl -X POST http://localhost:8000/api/register -H "Content-Type: application/json" \
  -d '{"name":"Ada Lovelace","email":"ada@example.com","password":"secret123"}'
```
```json
201 {"success":true,"message":"User registered","data":{"id":2,"name":"Ada Lovelace","email":"ada@example.com"}}
```
Failures: same email `409 {"success":false,"error":"Email is already registered"}`; bad email `400 {"success":false,"error":"email is not a valid email address"}`; short password `400 {"success":false,"error":"password must be at least 6 characters"}`.

```bash
curl -X POST http://localhost:8000/api/login -H "Content-Type: application/json" \
  -d '{"email":"ada@example.com","password":"secret123"}'
```
```json
200 {"success":true,"token":"1|neuCi4CTRwEGPx6CnEwb6uagIRTRfdqX8QUDeqOQcd749859","data":{"id":2,"name":"Ada Lovelace","email":"ada@example.com"}}
```
Wrong password: `401 {"success":false,"error":"Invalid credentials"}`. (Your token will differ.)

## Reading data (public)

```bash
curl http://localhost:8000/api/categories
curl http://localhost:8000/api/categories/1
curl http://localhost:8000/api/categories/3/tasks
curl http://localhost:8000/api/tasks
curl http://localhost:8000/api/tasks/1
```
```json
200 {"success":true,"data":[{"id":1,"name":"Work",...},{"id":2,"name":"Personal",...},{"id":3,"name":"School",...}],"count":3}
200 {"success":true,"data":{"id":1,"title":"Finish HW4 plan","done":false,"category_id":3,"user_id":1,...}}
```
Failures: unknown id `404 {"success":false,"error":"Task not found"}` (or `"Category not found"`); non-numeric id `400 {"success":false,"error":"Invalid id"}`.

## Writing data (bearer token)

```bash
TOKEN="1|your-token-here"

curl -X POST http://localhost:8000/api/tasks -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" -d '{"title":"Write tutorial","category_id":3}'
```
```json
201 {"success":true,"message":"Task created","data":{"id":3,"title":"Write tutorial","done":false,"category_id":3,"user_id":2,...}}
```

```bash
curl -X PUT http://localhost:8000/api/tasks/3 -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"title":"Write tutorial (done)","category_id":3,"done":true}'
```
```json
200 {"success":true,"message":"Task updated","data":{"id":3,"title":"Write tutorial (done)","done":true,...}}
```

```bash
curl -X DELETE http://localhost:8000/api/tasks/3 -H "Authorization: Bearer $TOKEN"
```
```json
200 {"success":true,"message":"Task deleted","data":{"id":3,...}}
```

Failures (all with a valid token unless noted):

| Request | Response |
|---|---|
| No token | `401 {"success":false,"error":"Missing bearer token"}` |
| Bad token | `401 {"success":false,"error":"Invalid token"}` |
| Missing title | `400 {"success":false,"error":"title is required"}` |
| Unknown `category_id` | `400 {"success":false,"error":"category_id does not exist"}` |
| `done` as a string | `400 {"success":false,"error":"done must be true or false"}` |
| PUT without `category_id` | `400 {"success":false,"error":"category_id is required"}` |
| Unknown or deleted id | `404 {"success":false,"error":"Task not found"}` |
| Malformed JSON | `400 {"success":false,"error":"Request body must be a valid JSON object"}` |

Other errors: unknown path `404 "Resource not found"`; `PATCH /api/tasks/1` gives `405 "Method not allowed"` with `Allow: GET, HEAD, PUT, DELETE`.

## Known limitations

- Any logged-in user can update or delete any task (the Stage 1 contract has no per-owner rule).
- Tokens do not expire.
- `artisan serve` is a development server, not for production.
- `run.sh` expects a Debian/Ubuntu-style system with `sudo` for the MySQL setup.

## Project links

- [Repository](https://github.com/jcramer777/Josh-Cramer-Repo-CSC640)
- [Test results](https://github.com/jcramer777/Josh-Cramer-Repo-CSC640/tree/main/code/tests/results)
- [Stage 1 vs Stage 2 comparison](https://github.com/jcramer777/Josh-Cramer-Repo-CSC640/blob/main/presentation/comparison.md)

## Credits and AI assistance

Adapted from my Stage 1 tutorial. Setup scripts adapted from the course `run1.sh` to `run5.sh` examples (ASE 230 modules 2 and 3). The Stage 2 scaffolding (Hugo layouts, Docker files, first drafts of this page and the comparison) was drafted with Claude (Anthropic); I reviewed, ran and tested everything and can explain it.
