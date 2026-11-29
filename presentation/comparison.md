# Stage 1 vs Stage 2 Comparison

Same To-Do Task API, same 52 acceptance assertions (`code/tests/run_tests.sh`), built twice: Stage 1 in raw PHP/MySQL behind NGINX, Stage 2 in Laravel with Sanctum, a setup script and Docker.

## Test results (side by side)

| Version | How it was started | Result | Evidence |
|---|---|---|---|
| Stage 1 (raw PHP, NGINX) | Manual setup, port 8080 | 52 of 52 pass | [stage1_results.txt](../code/tests/results/stage1_results.txt) |
| Stage 2 (Laravel) | `code/stage2/run.sh`, port 8000 | 52 of 52 pass | [stage2_results.txt](../code/tests/results/stage2_results.txt) |
| Stage 2 (Docker) | `code/stage2/setup.sh`, port 8000 | 52 of 52 pass | [stage2-docker_results.txt](../code/tests/results/stage2-docker_results.txt) |

## What the tools automated

- **Routing, validation plumbing and errors:** Laravel routes and one central exception handler replaced Stage 1's hand-written router and repeated error code.
- **Database work:** Eloquent models and migrations replaced hand-written SQL and `schema.sql`; there is no raw SQL in the application.
- **Authentication:** Sanctum issues, hashes and checks bearer tokens. In Stage 1 I wrote the token table, hashing and lookup myself.
- **Setup:** `run.sh` checks prerequisites, creates the database and user, installs dependencies, writes `.env`, migrates, seeds and starts the server. `setup.sh` builds and starts the Docker environment (app plus MySQL) and waits until it is ready.

## What stayed manual

- Installing the prerequisites (PHP and its extensions, Composer, MySQL, Docker) and entering the sudo password.
- The business rules: I still wrote the strict validation messages and the response shapes so Laravel would match the Stage 1 contract exactly.
- The acceptance tests, the documentation, and deciding what "correct" means. The tests did not change between stages.

## Benefits and costs

**Benefits:** much less code to maintain, a standard structure another developer recognizes, safer token and password handling by default, and one command to a working API (`run.sh` or `setup.sh`) instead of a long manual setup.

**Costs:** a large dependency tree and a longer first install, more concepts to learn (middleware, Eloquent casts, service container), and framework defaults that can surprise you. Example from this project: when a request failed authentication and did not send `Accept: application/json`, Laravel tried to redirect to a `login` route that does not exist, and the API returned 500 instead of 401. My acceptance script always sent that header, so all 52 tests passed anyway; I found it by capturing the examples with plain `curl`. The fix was one line (`redirectGuestsTo`) in `bootstrap/app.php`. Docker adds image build time and one more tool to debug.

**Takeaway:** the framework automates the plumbing, but it does not remove the need for tests that behave like a real client.
