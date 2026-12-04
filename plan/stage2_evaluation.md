# Stage 2 Evaluation

Josh Cramer, CSC 640, HW4 Part 3. Option 2 (To-Do Task API). Stage 2: Laravel + Sanctum, `run.sh`, Docker + `setup.sh`, Hugo, GitHub Actions.

Self-grading rules are the same as `stage1_evaluation.md`: each score has a link to evidence and a short reason, and I did not give points for anything I could not show running.

Repository: https://github.com/jcramer777/Josh-Cramer-Repo-CSC640 (tag `stage2` is the submitted Stage 2; tag `stage1-final` is the submitted Stage 1).
Live documentation: https://jcramer777.github.io/Josh-Cramer-Repo-CSC640/

## Schedule (20 points)

| Criterion | Pts | Earned | Evidence and reason |
|---|---:|---|---|
| Milestones completed on or before planned dates (10 x on time / total) | 10 | [6.7/10] | [plan/HW4_plan_stage2.md](../plan/HW4_plan_stage2.md). Milestone 1: plan 11/25, actual 11/28 (late, Thanksgiving). Milestone 2: plan 11/30, actual 11/28. Milestone 3: plan 12/4, actual 11/28. Part 3 submission: plan 12/7, actual [FILL: date you submit on Canvas] (not counted as a milestone). Calculation: 10 x 2 on time (Milestones 2 and 3) / 3 milestones = 6.7. |
| Plan vs Actual kept up to date; changes explained | 10 | [9/10] | Plan file edited as work happened (commits `2eac7a5`, `22ea3b7`); Reason for my score: Milestone 1 was late (planned 11/25, done 11/28) because I was out of town for Thanksgiving. I recorded that and every other actual date in the plan as the work was finished. |
| **Total** | **20** | **[15.7/20]** | |

## Implementation and Quality (60 points)

| Criterion | Pts | Earned | Evidence and reason |
|---|---:|---|---|
| Stage 1 contract implemented with Laravel routing/controllers | 5 | [5/5] | [routes/api.php](../code/stage2/routes/api.php), [controllers](../code/stage2/app/Http/Controllers/). 10 endpoints; same JSON shapes and messages as Stage 1; 52/52 in [stage2_results.txt](../code/tests/results/stage2_results.txt). Reason: All 10 endpoints are Laravel routes and controllers with the same JSON shapes and error messages as Stage 1. The shared acceptance tests pass 52 of 52. |
| Eloquent models and relationships; no raw SQL for application DB operations | 5 | [5/5] | [models](../code/stage2/app/Models/) (`Task` belongs to `Category` and `User`; `Category` has many `Task`), [migrations](../code/stage2/database/migrations/). Check: `grep -rn "DB::\|->raw\|statement(" code/stage2/app` returns no matches (exit status 1). Reason: Task, Category and User are Eloquent models with relationships, and the tables come from migrations. |
| Sanctum bearer authentication: authorized access and invalid/missing-token rejection | 5 | [5/5] | [AuthController](../code/stage2/app/Http/Controllers/AuthController.php), `auth:sanctum` group in `routes/api.php`, 401 handler in `bootstrap/app.php`. Tests cover valid, missing and invalid tokens. Also fixed a defect found with plain `curl` (commit `763c76d`). Reason: Sanctum issues tokens at login, and auth:sanctum protects POST, PUT and DELETE on tasks. The tests cover a valid token, a missing token and an invalid token. I also found that a request without an Accept header returned 500, and I fixed it to return 401 |
| Same Stage 1 acceptance assertions run against Laravel, side-by-side results | 5 | [5/5] | Same `code/tests/run_tests.sh`, 52 assertions. Table in [comparison.md](../presentation/comparison.md); results [stage1](../code/tests/results/stage1_results.txt), [stage2](../code/tests/results/stage2_results.txt), [stage2-docker](../code/tests/results/stage2-docker_results.txt). Reason: The same 52 assertions ran against Stage 1, Stage 2 and Stage 2 in Docker. All three results files are saved, and the table is in comparison.md. I did not change any test to make Stage 2 pass |
| Adapted shell script with explanation and references | 5 | [5/5] | [run.sh](../code/stage2/run.sh) header comments cite ASE 230 `run1-5.sh`; credits in [README](../README.md). Reason: run.sh is adapted from the course run1-5.sh examples. Its header comments explain each step and cite the originals, and the README credits them |
| `run.sh` starts Laravel from documented prerequisites; acceptance tests pass | 15 | [15/15] | Prerequisites in README and checked by the script. Ran `run.sh` locally and from a clean clone: 52/52 ([stage2_results.txt](../code/tests/results/stage2_results.txt)). Reason: From the documented prerequisites, run.sh creates the database, installs dependencies, migrates and seeds, and starts the API. 52 of 52 tests pass, including from a fresh clone |
| Docker/Compose runs the application and its required services | 10 | [10/10] | [Dockerfile](../code/stage2/Dockerfile), [docker-compose.yml](../code/stage2/docker-compose.yml), [entrypoint](../code/stage2/docker/entrypoint.sh): app image + `mysql:8.0` with healthcheck. Reason: Compose runs the Laravel app image and MySQL 8, with a healthcheck so the app waits for the database |
| `setup.sh` builds and starts the environment; tests pass against the container | 10 | [10/10] | [setup.sh](../code/stage2/setup.sh); ran from a clean clone, then `docker compose down -v`; 52/52 in [stage2-docker_results.txt](../code/tests/results/stage2-docker_results.txt). Reason: setup.sh builds the image and starts the containers. From a fresh clone, 52 of 52 tests pass against the container, and docker compose down -v resets it |
| **Total** | **60** | **[60/60]** | |

## Documentation and Publication (20 points)

| Criterion | Pts | Earned | Evidence and reason |
|---|---:|---|---|
| Hugo tutorial adapted from Stage 1; accurate API, setup/run/test instructions and examples | 10 | [10/10] | [Tutorial page](https://jcramer777.github.io/Josh-Cramer-Repo-CSC640/tutorial/), source [tutorial.md](../presentation/hugo/content/tutorial.md). Examples captured from the running API. Reason: The tutorial is adapted from my Stage 1 tutorial, with both setup paths, the test command, and examples captured from the running API. It is published on GitHub Pages. |
| Half-page `comparison.md`: benefits, costs, remaining manual work, links to results | 5 | [5/5] | [comparison.md](../presentation/comparison.md). Reason: It covers what the tools automated, what stayed manual, and the benefits and costs, with a results table linking the three results files. It also includes the 401 finding |
| GitHub Actions builds and publishes the Hugo site on push; working project links | 5 | [5/5] | [hugo.yml](../.github/workflows/hugo.yml); green runs in the Actions tab; project links on the tutorial page open. Reason: The workflow builds the site and deploys to GitHub Pages on every push. The runs are green, and the project links on the tutorial page open. |
| **Total** | **20** | **[20/20]** | |

## Known issues and notes

- Milestone 1 was late (Thanksgiving travel); recorded in the plan.
- Found and fixed a 401-vs-500 defect that my acceptance tests did not catch, because they always send `Accept: application/json` (commit `763c76d`). The tests were not weakened.
- AI assistance (Claude) is described in the README and the tutorial credits. I can explain the code, tests and design.

## Final Checks

- [x] Both runnable stages are preserved and identified (`code/stage1/`, `code/stage2/`, tags `stage1-final` and `stage2`).
- [x] Repository has `code/`, `presentation/` and `plan/` (updated Plan vs Actual).
- [x] README, criteria and test results are in the repository; its link is on my HW1 Canvas progress page.
- [x] No secrets committed.
- [x] AI assistance and reused material are cited.
- [x] I will submit `peer-review.md` on Canvas (HW4 Part 3 Peer Review).

**Total: [95.7/100]** (Schedule + Implementation + Documentation)
