# To-Do Task API (HW4: Build, Verify, and Compare)

A small REST API (users, categories, tasks) built twice: **Stage 1** with raw PHP + MySQL behind NGINX, **Stage 2** with Laravel (Eloquent, Sanctum), Docker and a Hugo documentation site. Both stages pass the same 52 acceptance assertions.

> **Submitted versions**
> - **Stage 1** (HW4 Part 2): directory `code/stage1/`, git tag `stage1-final`.
> - **Stage 2** (HW4 Part 3): directory `code/stage2/`, git tag `stage2`. Stage 2 does not change Stage 1.
>
> **Status:** 52 of 52 acceptance assertions pass for all three runs: Stage 1 ([results](code/tests/results/stage1_results.txt)), Stage 2 with `run.sh` ([results](code/tests/results/stage2_results.txt)), and Stage 2 in Docker with `setup.sh` ([results](code/tests/results/stage2-docker_results.txt)).
>
> **Documentation site (Hugo, GitHub Pages):** https://jcramer777.github.io/Josh-Cramer-Repo-CSC640/ ([Stage 2 tutorial](https://jcramer777.github.io/Josh-Cramer-Repo-CSC640/tutorial/)). **Comparison:** [`presentation/comparison.md`](presentation/comparison.md).

## Contents

| Path | What |
|---|---|
| [`acceptance.md`](acceptance.md) | Success and failure cases for all 10 endpoints, including token cases |
| [`code/stage1/`](code/stage1/) | Stage 1: PHP + MySQL + NGINX (`api/`, `nginx/`, `setup.sh`, `run.sh`, `reset_db.sh`) |
| [`code/stage2/`](code/stage2/) | Stage 2: Laravel + Sanctum (`app/`, `routes/`, `database/`, `run.sh`, `Dockerfile`, `docker-compose.yml`, `setup.sh`) |
| [`code/tests/run_tests.sh`](code/tests/run_tests.sh) | Executable acceptance tests (shared by both stages) |
| [`code/tests/results/`](code/tests/results/) | Saved test results per stage (`stage1`, `stage2`, `stage2-docker`); [`test_page/`](code/tests/results/test_page/) has screenshots of the Stage 1 HTML/JavaScript test page |
| [`presentation/comparison.md`](presentation/comparison.md) | Half-page Stage 1 vs Stage 2 comparison with links to the test results |
| [`presentation/hugo/`](presentation/hugo/) | Hugo site source (published by `.github/workflows/hugo.yml`) |
| [`presentation/stage1_tutorial.md`](presentation/stage1_tutorial.md) and [`.pdf`](presentation/stage1_tutorial.pdf) | Stage 1 Marp tutorial |
| [`plan/`](plan/) | [`HW4_plan_stage1.md`](plan/HW4_plan_stage1.md), [`HW4_plan_stage2.md`](plan/HW4_plan_stage2.md) (Plan vs Actual dates), [`stage1_evaluation.md`](plan/stage1_evaluation.md), [`stage2_evaluation.md`](plan/stage2_evaluation.md), Part 1 checklist, HW1 proposal; [`evidence/`](plan/evidence/) has the Laravel trial screenshots |

## API (all under `/api`)

| Method and path | Auth |
|---|---|
| `POST /api/register`, `POST /api/login` | public |
| `GET /api/categories`, `GET /api/categories/{id}`, `GET /api/categories/{id}/tasks` | public |
| `GET /api/tasks`, `GET /api/tasks/{id}` | public |
| `POST /api/tasks`, `PUT /api/tasks/{id}`, `DELETE /api/tasks/{id}` | **bearer token** |

Responses are JSON: `{"success": true, "data": ...}` or `{"success": false, "error": "..."}`.

## Stage 1: setup, run, test

Prerequisites (Ubuntu / WSL2): `nginx`, `php-fpm`, `php-mysql`, `php-mbstring`, `mysql-server`, `curl` (installers: ASE 230 `course_tools/`).

```bash
bash code/stage1/setup.sh                       # MySQL database/user, schema + seed data, NGINX site on port 8080
bash code/stage1/run.sh                         # start services later; checks http://localhost:8080/api
bash code/stage1/reset_db.sh                    # restore seed data before a test run
STAGE=stage1 bash code/tests/run_tests.sh       # acceptance tests; exit code 0 = all passed
```

- API: <http://localhost:8080/api>
- HTML/JavaScript test page: <http://localhost:8080/test.html>

## Stage 2: Laravel setup, run, test

Prerequisites (Ubuntu / WSL2): `php-cli` 8.3+ with `php-mbstring`, `php-xml`, `php-curl`, `php-mysql`; `composer`; `mysql-server`; `unzip`; `curl`. Docker (with Compose) is needed only for the Docker path. The scripts check prerequisites and say what is missing.

**Local, with `run.sh`** (creates the `todo_api_laravel` database and user, installs dependencies, writes `.env`, migrates and seeds, starts the API on port 8000):

```bash
bash code/stage2/run.sh                                           # API at http://localhost:8000/api
STAGE=stage2 BASE_URL=http://localhost:8000 bash code/tests/run_tests.sh
bash code/stage2/run.sh stop                                      # stop the server
```

**Docker, with `setup.sh`** (builds the app image, starts the app and MySQL with Compose, waits until the API is ready):

```bash
bash code/stage2/setup.sh                                         # API at http://localhost:8000/api
STAGE=stage2-docker BASE_URL=http://localhost:8000 bash code/tests/run_tests.sh
cd code/stage2 && docker compose down -v                          # stop and reset
```

Stage 1 and Stage 2 use separate databases (`todo_api` and `todo_api_laravel`) and ports (8080 and 8000). Full examples and error tables are in the [Stage 2 tutorial](https://jcramer777.github.io/Josh-Cramer-Repo-CSC640/tutorial/).

## Credits and AI assistance

**Reused and adapted from ASE 230** ([`nkuase/ase230`](https://github.com/nkuase/ase230)):

- `module1/code/6_RestAPI/api/` (`index.php`, `handlers_pdo.php`, `database.php`, `schema.sql`) for the Stage 1 front controller, JSON responses and PDO pattern.
- `module1/code/6_RestAPI/api_tests/curl/` for the curl-based test style.
- `module1/code/5_Webserver_using_NGINX/nginx.conf` for NGINX with PHP-FPM.
- `module1/code/7_Security/Basics/bearer/` for the bearer-token idea.
- `module2/code/1_Laravel/5. Bearer Token APIs/` (`run1-5.sh`, `test1-5.sh`) as the model for the Stage 2 `run.sh` (header comments in the script cite the files it adapts). The Laravel trial run (11/8) is in [`plan/evidence/`](plan/evidence/).

The To-Do domain (users, categories, tasks), the 10-endpoint contract and the acceptance tests are specific to this project; they are not the ASE 230 student API.

**Related lecture slides** (ASE 230 `module1/pdf/`): the Stage 1 code follows the topics of `5_Webserver_using_NGINX/2. Setting up NGINX for PHP.pdf`, `6_RestAPI/2. Building REST API Server with PHP and JSON.pdf`, `6_RestAPI/3. Connecting REST API Server to MySQL with PDO.pdf` and `6_RestAPI/4. Testing REST API Server.pdf`. I built from the course code files listed above, not from specific slide pages, so I cite no page numbers.

**AI assistance:** Claude (Anthropic) was used for both stages.

- *Stage 1:* Claude wrote the first drafts of the Stage 1 code (`index.php`, SQL, NGINX config, scripts), the acceptance test script, the HTML test page, and the plan, tutorial and evaluation documents. I ran the setup, the 52 acceptance tests, the test page and the Laravel trial on my own machine (WSL2 Ubuntu, MySQL, NGINX) and fixed the NGINX port 80 conflict there. On 11/17 I re-ran the setup scripts, the acceptance tests (52 passed, 0 failed) and the test page myself, and saved dated screenshots in `code/tests/results/test_page/`. The Stage 1 tutorial examples were first captured against a SQLite test copy of the API, then the real MySQL version was checked with the same acceptance tests (52 passed, 0 failed).
- *Stage 2:* Claude drafted the Laravel code (migrations, models, controllers, routes, the central exception handler), `run.sh`, the Dockerfile, `docker-compose.yml`, `setup.sh` and entrypoint, the Hugo layouts and GitHub Actions workflow, and the first drafts of the Stage 2 tutorial and `comparison.md`. I typed or pasted the files, ran every script and test on my own machine (local and Docker, including clean clones), and reviewed the drafts. I found and fixed a real defect by capturing the tutorial examples with plain `curl`: unauthenticated requests without an `Accept: application/json` header returned 500 instead of 401, because Laravel tried to redirect to a login route that does not exist. The acceptance tests did not catch it because they always send that header. The fix is a one-line change in `bootstrap/app.php` (commit `763c76d`). Claude also tutored me through the design, and I can explain the code, tests and design.
