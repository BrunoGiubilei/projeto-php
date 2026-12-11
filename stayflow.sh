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
  local error
  if error="$(docker info 2>&1 >/dev/null)"; then
    return
  fi

  if grep -qi 'permission denied' <<< "$error"; then
    echo "Docker is not accessible from this shell (permission denied)." >&2
    echo "This terminal was probably opened before you joined the 'docker' group." >&2
    echo "Run 'newgrp docker' in this terminal, or open a new one." >&2
  elif grep -qi 'cannot connect' <<< "$error"; then
    echo "The Docker daemon is not running." >&2
    echo "Start it with 'sudo systemctl start docker' and try again." >&2
  else
    echo "Docker is not available: $error" >&2
  fi

  exit 1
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
