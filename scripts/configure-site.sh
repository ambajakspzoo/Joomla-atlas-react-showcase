#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
PROJECT="$(basename "$ROOT")"
COMPOSE="docker compose -f $ROOT/compose.yaml"

case "$PROJECT" in
  joomla) KEY=mpc ;;
  joomla-acme) KEY=acme ;;
  joomla-nordic) KEY=nordic ;;
  *) echo "Unknown project directory: $PROJECT" >&2; exit 1 ;;
esac

$COMPOSE up -d joomla

docker compose -f "$ROOT/compose.yaml" cp "$ROOT/../joomla/scripts/configure-site.php" joomla:/var/www/html/cli/configure-site.php
$COMPOSE exec -T joomla php /var/www/html/cli/configure-site.php "$KEY"
$COMPOSE exec -T joomla php /var/www/html/cli/joomla.php cache:clean

echo "Configured $KEY — open http://localhost:$(grep -E '^\s+-\s+"[0-9]+:80"' "$ROOT/compose.yaml" | head -1 | grep -oE '[0-9]+')"
