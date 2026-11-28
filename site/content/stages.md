---
title: "Stage 1 vs Stage 2"
---

Both stages expose the same API and pass the same 52 acceptance tests (`code/tests/run_tests.sh`).

| Area | Stage 1 | Stage 2 |
|------|---------|---------|
| Framework | PHP front controller (`index.php`) | Laravel 13 |
| Web server | NGINX + PHP-FPM (port 8080) | `php artisan serve` (port 8000) |
| Database access | PDO prepared statements | Eloquent ORM |
| Schema | Hand-written `schema.sql` | Migrations |
| Passwords | bcrypt via `password_hash` | bcrypt via the model's `hashed` cast |
| Tokens | Random token, SHA-256 hash in `api_tokens` | Sanctum, SHA-256 hash in `personal_access_tokens` |
| Auth check | `require_user()` inside the router | `auth:sanctum` middleware on a route group |
| Error responses | `fail()` / `respond()` helpers | One exception handler in `bootstrap/app.php` |
| Validation | Hand-written `validate_task` | Hand-written in the controller, to keep 400 (Laravel defaults to 422) and strict types |
