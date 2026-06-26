# MPC Joomla Project

Local Joomla 5 site with custom extensions, run via Docker.

> **Three-project setup:** This is the **MPC** site (port 8080). See also [joomla-acme](../joomla-acme) (port 8081) and [joomla-nordic](../joomla-nordic) (port 8082) — each with 6 components, 6 modules, and 6 plugins.

## Quick start

```bash
chmod +x scripts/*.sh
./scripts/install-extensions.sh
```

Then open:

- Site: http://localhost:8080
- Administrator: http://localhost:8080/administrator
- Login: `admin` / `admin12345678`

## Extensions

### Components

| Extension | Description |
|-----------|-------------|
| `com_greeting` | Simple greeting view (site + admin) |
| `com_notes` | Sample notes list (site + admin) |
| `com_faq` | FAQ with sample Q&A (site + admin) |
| `com_team` | Team roster (site + admin) |
| `com_events` | Upcoming events list (site + admin) |
| `com_portfolio` | Project portfolio (site + admin) |

Frontend URLs (after creating menu items):

- `index.php?option=com_greeting`
- `index.php?option=com_notes`
- `index.php?option=com_faq`
- `index.php?option=com_team`
- `index.php?option=com_events`
- `index.php?option=com_portfolio`

### Modules

| Extension | Description |
|-----------|-------------|
| `mod_greeting` | Configurable greeting text |
| `mod_clock` | Current server time |
| `mod_banner` | Styled promotional banner |
| `mod_quote` | Quote of the day |
| `mod_social` | Configurable social media links |
| `mod_contact` | Contact details box |

Publish modules under **Content → Site Modules**.

### Plugins

| Extension | Group | Description |
|-----------|-------|-------------|
| `plg_system_mpcdemo` | system | Loads on site bootstrap |
| `plg_content_mpcdemo` | content | Appends footer to articles |
| `plg_system_mpctimestamp` | system | Adds render timestamp meta tag |
| `plg_content_mpcreadtime` | content | Shows estimated article read time |
| `plg_system_mpcsecurity` | system | Adds X-Frame-Options and nosniff headers |
| `plg_content_mpchighlight` | content | Highlights first paragraph of articles |

## Commands

```bash
# Start / stop
docker compose up -d
docker compose down

# Rebuild extension packages only
./scripts/build-packages.sh

# Rebuild and configure an already-installed site
./scripts/configure-site.sh

# Install a single package manually
docker compose exec joomla php cli/joomla.php extension:install --path=/packages/com_greeting.zip
```

## Project layout

```
compose.yaml          Docker services (Joomla + MySQL)
extensions/           Extension source code
packages/             Built install ZIPs (generated)
scripts/              Build and install helpers
```
