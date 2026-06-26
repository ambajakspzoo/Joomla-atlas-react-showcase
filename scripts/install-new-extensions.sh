#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
COMPOSE="docker compose -f $ROOT/compose.yaml"

install_package() {
  local package="$1"
  echo "Installing $package..."
  $COMPOSE exec -T joomla bash -c "
    cp /packages/$package /var/www/html/tmp/
    chown www-data:www-data /var/www/html/tmp/$package
    php /var/www/html/cli/joomla.php extension:install --path=/var/www/html/tmp/$package
  "
}

"$ROOT/scripts/build-packages.sh"
$COMPOSE up -d --force-recreate joomla

NEW_PACKAGES=(
  com_events.zip
  com_portfolio.zip
  mod_social.zip
  mod_contact.zip
  plg_system_mpcsecurity.zip
  plg_content_mpchighlight.zip
)

for package in "${NEW_PACKAGES[@]}"; do
  install_package "$package"
done

echo "Enabling new plugins..."
$COMPOSE exec -T db mysql -ujoomla -pjoomla joomla -e \
  "UPDATE joom_extensions SET enabled=1 WHERE element IN ('mpcsecurity', 'mpchighlight');" 2>/dev/null || true

echo "New extensions installed:"
$COMPOSE exec -T joomla php /var/www/html/cli/joomla.php extension:list --type=component | grep -E 'com_events|com_portfolio' || true
$COMPOSE exec -T joomla php /var/www/html/cli/joomla.php extension:list --type=module | grep -E 'mod_social|mod_contact' || true
$COMPOSE exec -T joomla php /var/www/html/cli/joomla.php extension:list --type=plugin | grep -E 'mpcsecurity|mpchighlight' || true
