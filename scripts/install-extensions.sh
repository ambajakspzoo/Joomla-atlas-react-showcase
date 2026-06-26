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

echo "Starting Joomla..."
$COMPOSE up -d --force-recreate joomla

echo "Waiting for Joomla installation..."
for i in $(seq 1 60); do
  if $COMPOSE exec -T joomla test -f /var/www/html/configuration.php; then
    echo "Joomla is installed."
    break
  fi
  if [ "$i" -eq 60 ]; then
    echo "Timed out waiting for Joomla installation." >&2
    exit 1
  fi
  sleep 5
done

for package in com_greeting.zip com_notes.zip com_faq.zip com_team.zip com_events.zip com_portfolio.zip mod_greeting.zip mod_clock.zip mod_banner.zip mod_quote.zip mod_social.zip mod_contact.zip plg_system_mpcdemo.zip plg_content_mpcdemo.zip plg_system_mpctimestamp.zip plg_content_mpcreadtime.zip plg_system_mpcsecurity.zip plg_content_mpchighlight.zip; do
  install_package "$package"
done

echo "Configuring menus, modules, and sample content..."
"$ROOT/scripts/configure-site.sh"

echo "Installed extensions:"
$COMPOSE exec -T joomla php /var/www/html/cli/joomla.php extension:list --type=component | grep -E 'com_greeting|com_notes|com_faq|com_team|com_events|com_portfolio' || true
$COMPOSE exec -T joomla php /var/www/html/cli/joomla.php extension:list --type=module | grep -E 'mod_greeting|mod_clock|mod_banner|mod_quote|mod_social|mod_contact' || true
$COMPOSE exec -T joomla php /var/www/html/cli/joomla.php extension:list --type=plugin | grep -iE 'mpcdemo|mpctimestamp|mpcreadtime|mpcsecurity|mpchighlight' || true

echo
echo "Joomla site:  http://localhost:8080"
echo "Admin login:  admin / admin12345678"
