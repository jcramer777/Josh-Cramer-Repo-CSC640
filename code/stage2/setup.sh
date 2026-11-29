#!/bin/bash
# Stage 2 (Docker): build the images, start MySQL and the Laravel API in containers, and wait until
# the API answers. Needs Docker with the Compose plugin.
# Usage:  bash setup.sh          Stop:  docker compose down      Reset data: docker compose down -v
set -euo pipefail

HERE="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$HERE"
PORT="${APP_PORT:-8000}"

command -v docker >/dev/null || { echo "Missing required tool: docker" >&2; exit 1; }
docker compose version >/dev/null 2>&1 || { echo "Missing the Docker Compose plugin (docker compose)" >&2; exit 1; }
docker info >/dev/null 2>&1 || { echo "The Docker daemon is not running (Docker Desktop, or: sudo service docker start)" >&2; exit 1; }

if ss -ltn 2>/dev/null | grep -qE ":$PORT[[:space:]]"; then
  echo "Port $PORT is already in use. Stop the run.sh server (bash run.sh stop) or use another port: APP_PORT=8001 bash setup.sh" >&2
  exit 1
fi

APP_PORT="$PORT" docker compose up --build -d

# Do not claim success until the API really answers.
for _ in $(seq 1 60); do
  if curl -sf "http://localhost:$PORT/api" >/dev/null; then
    echo
    echo "Stage 2 (Docker) is ready: http://localhost:$PORT/api"
    echo "Run the tests:  STAGE=stage2-docker BASE_URL=http://localhost:$PORT bash $HERE/../tests/run_tests.sh"
    echo "Stop:           docker compose down"
    exit 0
  fi
  sleep 2
done

echo "SETUP FAILED: http://localhost:$PORT/api does not answer." >&2
docker compose logs --tail 30 app >&2
exit 1
