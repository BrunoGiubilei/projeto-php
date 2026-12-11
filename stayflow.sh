#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$ROOT"

# Used by docker-compose so the Angular dev server can write to frontend/
# as the same user that owns the files on the host.
export APP_UID="$(id -u)"
export APP_GID="$(id -g)"

usage() {
  cat <<'EOF'
Usage: ./stayflow.sh <command>

Commands:
  start    Start backend (Laravel + MySQL) and frontend (Angular dev server)
  stop     Stop and remove the containers (the database volume is kept)
  status   Show the containers and the service URLs
  logs     Follow the logs of all services
EOF
}

require_docker() {
  if ! docker info >/dev/null 2>&1; then
    echo "Docker is not accessible from this shell." >&2
    echo "If you just installed it, run 'newgrp docker' or log out and back in." >&2
    exit 1
  fi
}

running_services() {
  docker compose ps --status running --services 2>/dev/null || true
}

show_urls() {
  local running
  running="$(running_services)"

  if grep -qx app <<< "$running"; then
    echo "Backend API: http://localhost:8080"
  else
    echo "Backend API: stopped"
  fi

  if grep -qx web <<< "$running"; then
    echo "Frontend:    http://localhost:4200"
  else
    echo "Frontend:    stopped"
  fi

  if grep -qx db <<< "$running"; then
    echo "MySQL:       localhost:3307 (database: stayflow, user: stayflow)"
  else
    echo "MySQL:       stopped"
  fi
}

case "${1:-}" in
  start)
    require_docker
    docker compose up -d
    echo
    show_urls
    ;;
  stop)
    require_docker
    docker compose down
    ;;
  status)
    require_docker
    docker compose ps
    echo
    show_urls
    ;;
  logs)
    require_docker
    docker compose logs -f --tail=80
    ;;
  *)
    usage
    exit 1
    ;;
esac
