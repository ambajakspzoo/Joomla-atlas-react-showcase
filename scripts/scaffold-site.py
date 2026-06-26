#!/usr/bin/env python3
"""Scaffold a complete Joomla 5 project with 6 components, 6 modules, 6 plugins."""

from __future__ import annotations

import argparse
import os
import stat
import textwrap
from pathlib import Path

DEV_ROOT = Path(__file__).resolve().parents[2]

PROJECTS = {
    "acme": {
        "dir": "joomla-acme",
        "port": 8081,
        "site_name": "Acme Corp",
        "vendor": "Acme",
        "description": "Corporate business site with Acme-branded extensions.",
        "volume_prefix": "acme",
        "components": [
            ("hero", "Hero", "Landing hero section", "Welcome to Acme Corp"),
            ("services", "Services", "Service offerings", "Our services"),
            ("testimonials", "Testimonials", "Customer testimonials", "What clients say"),
            ("pricing", "Pricing", "Pricing tiers", "Plans and pricing"),
            ("blog", "Blog", "Company blog posts", "Latest from our blog"),
            ("locations", "Locations", "Office locations", "Where to find us"),
        ],
        "modules": [
            ("hero", "Hero Banner", "Large hero headline", "headline", "Build better with Acme"),
            ("cta", "Call to Action", "Prominent CTA block", "button_text", "Get started"),
            ("features", "Features", "Feature highlights list", "title", "Why Acme"),
            ("newsletter", "Newsletter", "Newsletter signup prompt", "prompt", "Subscribe for updates"),
            ("partners", "Partners", "Partner names list", "title", "Our partners"),
            ("hours", "Business Hours", "Opening hours display", "title", "Business hours"),
        ],
        "plugins": [
            ("system", "acmeboot", "Acme Boot", "Acme system bootstrap plugin"),
            ("content", "acmecta", "Acme CTA", "Appends a CTA line to articles"),
            ("system", "acmeseo", "Acme SEO", "Adds description meta from article intro"),
            ("content", "acmeaside", "Acme Aside", "Wraps intro text in an aside box"),
            ("system", "acmecors", "Acme CORS", "Adds permissive CORS header for API routes"),
            ("content", "acmegallery", "Acme Gallery", "Adds gallery placeholder to articles"),
        ],
    },
    "nordic": {
        "dir": "joomla-nordic",
        "port": 8082,
        "site_name": "Nordic Labs",
        "vendor": "Nordic",
        "description": "Nordic Labs site with product and guide extensions.",
        "volume_prefix": "nordic",
        "components": [
            ("products", "Products", "Product catalog", "Our products"),
            ("guides", "Guides", "How-to guides", "Guides and tutorials"),
            ("reviews", "Reviews", "Product reviews", "Customer reviews"),
            ("jobs", "Jobs", "Job openings", "Open positions"),
            ("partners", "Partners", "Partner directory", "Our partners"),
            ("news", "News", "Company news", "Latest news"),
        ],
        "modules": [
            ("products", "Featured Products", "Highlighted products", "title", "Featured products"),
            ("weather", "Weather", "Weather snapshot widget", "city", "Oslo"),
            ("tips", "Daily Tips", "Rotating daily tips", "title", "Tip of the day"),
            ("searchbox", "Search Box", "Styled search input", "placeholder", "Search guides..."),
            ("badges", "Badges", "Certification badges", "title", "Certifications"),
            ("updates", "Updates", "Recent updates feed", "title", "Recent updates"),
        ],
        "plugins": [
            ("system", "nordicboot", "Nordic Boot", "Nordic system bootstrap plugin"),
            ("content", "nordicnote", "Nordic Note", "Adds an info note to articles"),
            ("system", "nordicmeta", "Nordic Meta", "Adds author meta tag on articles"),
            ("content", "nordicrefs", "Nordic References", "Appends references section"),
            ("system", "nordicheaders", "Nordic Headers", "Adds security headers"),
            ("content", "nordicintro", "Nordic Intro", "Prepends intro badge to articles"),
        ],
    },
}


def w(path: Path, content: str) -> None:
    path.parent.mkdir(parents=True, exist_ok=True)
    path.write_text(textwrap.dedent(content).lstrip("\n"))


def ns_vendor(vendor: str, kind: str, name: str) -> str:
    parts = name.replace("_", " ").title().replace(" ", "")
    if kind == "component":
        return f"{vendor}\\Component\\{parts}"
    if kind == "module":
        return f"{vendor}\\Module\\{parts}"
    return f"{vendor}\\Plugin\\{name.split('_', 1)[-1].title().replace('_', '')}"


def plugin_class_name(element: str, vendor: str, group: str) -> str:
    return f"{vendor}\\Plugin\\{group.title()}\\{element.title()}\\Extension\\{element.title()}"


def create_component(root: Path, vendor: str, slug: str, title: str, desc: str, heading: str) -> None:
    ns = ns_vendor(vendor, "component", slug)
    view = slug if slug != "blog" else "blog"
    view_class = view.replace("_", " ").title().replace(" ", "")
    base = root / "extensions" / f"com_{slug}"
    const = f"COM_{slug.upper()}"

    w(base / f"com_{slug}.xml", f"""\
    <?xml version="1.0" encoding="utf-8"?>
    <extension type="component" method="upgrade">
        <name>com_{slug}</name>
        <element>com_{slug}</element>
        <author>{vendor}</author>
        <creationDate>2025-06-25</creationDate>
        <copyright>(C) 2025 {vendor}</copyright>
        <license>GNU General Public License version 2 or later</license>
        <version>1.0.0</version>
        <description>{const}_XML_DESCRIPTION</description>
        <namespace path="src">{ns}</namespace>
        <files folder="site">
            <folder>src</folder>
            <folder>tmpl</folder>
            <folder>language</folder>
        </files>
        <administration>
            <menu>{const}</menu>
            <files folder="admin">
                <folder>services</folder>
                <folder>src</folder>
                <folder>tmpl</folder>
                <folder>language</folder>
            </files>
        </administration>
    </extension>
    """)

    w(base / "admin/services/provider.php", f"""\
    <?php
    defined('_JEXEC') or die;
    use Joomla\\CMS\\Dispatcher\\ComponentDispatcherFactoryInterface;
    use Joomla\\CMS\\Extension\\ComponentInterface;
    use Joomla\\CMS\\Extension\\MVCComponent;
    use Joomla\\CMS\\Extension\\Service\\Provider\\ComponentDispatcherFactory;
    use Joomla\\CMS\\Extension\\Service\\Provider\\MVCFactory;
    use Joomla\\CMS\\MVC\\Factory\\MVCFactoryInterface;
    use Joomla\\DI\\Container;
    use Joomla\\DI\\ServiceProviderInterface;
    return new class () implements ServiceProviderInterface {{
        public function register(Container $container): void
        {{
            $container->registerServiceProvider(new ComponentDispatcherFactory('\\\\{ns}'));
            $container->registerServiceProvider(new MVCFactory('\\\\{ns}'));
            $container->set(ComponentInterface::class, function (Container $container) {{
                $component = new MVCComponent($container->get(ComponentDispatcherFactoryInterface::class));
                $component->setMVCFactory($container->get(MVCFactoryInterface::class));
                return $component;
            }});
        }}
    }};
    """)

    for side in ("admin", "site"):
        pkg = "Administrator" if side == "admin" else "Site"
        w(base / f"{side}/src/Controller/DisplayController.php", f"""\
        <?php
        namespace {ns}\\{pkg}\\Controller;
        use Joomla\\CMS\\MVC\\Controller\\BaseController;
        defined('_JEXEC') or die;
        class DisplayController extends BaseController {{ protected $default_view = '{view}'; }}
        """)
        w(base / f"{side}/src/Model/{view_class}Model.php", f"""\
        <?php
        namespace {ns}\\{pkg}\\Model;
        use Joomla\\CMS\\MVC\\Model\\BaseModel;
        defined('_JEXEC') or die;
        class {view_class}Model extends BaseModel {{
            public function getItems(): array {{
                return [
                    (object) ['title' => '{heading} item 1', 'summary' => '{desc} — sample entry one.'],
                    (object) ['title' => '{heading} item 2', 'summary' => '{desc} — sample entry two.'],
                    (object) ['title' => '{heading} item 3', 'summary' => '{desc} — sample entry three.'],
                ];
            }}
        }}
        """)
        w(base / f"{side}/src/View/{view_class}/HtmlView.php", f"""\
        <?php
        namespace {ns}\\{pkg}\\View\\{view_class};
        use Joomla\\CMS\\MVC\\View\\HtmlView as BaseHtmlView;
        defined('_JEXEC') or die;
        class HtmlView extends BaseHtmlView {{
            protected $items;
            public function display($tpl = null) {{ $this->items = $this->get('Items'); parent::display($tpl); }}
        }}
        """)
        w(base / f"{side}/tmpl/{view}/default.php", f"""\
        <?php defined('_JEXEC') or die; use Joomla\\CMS\\Language\\Text; ?>
        <div class="com-{slug}">
            <h{'1' if side == 'admin' else '2'}><?php echo Text::_('{const}_HEADING'); ?></h{'1' if side == 'admin' else '2'}>
            <ul>{'<?php foreach ($this->items as $item) : ?><li><strong><?php echo $this->escape($item->title); ?></strong> — <?php echo $this->escape($item->summary); ?></li><?php endforeach; ?>'}</ul>
        </div>
        """)
        w(base / f"{side}/language/en-GB/en-GB.com_{slug}.ini", f"{const}=\"{title}\"\n{const}_HEADING=\"{heading}\"\n")
        if side == "admin":
            w(base / f"{side}/language/en-GB/en-GB.com_{slug}.sys.ini", f"{const}=\"{title}\"\n{const}_XML_DESCRIPTION=\"{desc}\"\n")


def create_module(root: Path, vendor: str, slug: str, title: str, desc: str, param: str, default: str) -> None:
    ns = ns_vendor(vendor, "module", slug)
    const = f"MOD_{slug.upper()}"
    base = root / "extensions" / f"mod_{slug}"

    w(base / f"mod_{slug}.xml", f"""\
    <?xml version="1.0" encoding="utf-8"?>
    <extension type="module" client="site" method="upgrade">
        <name>mod_{slug}</name>
        <element>mod_{slug}</element>
        <author>{vendor}</author>
        <creationDate>2025-06-25</creationDate>
        <copyright>(C) 2025 {vendor}</copyright>
        <license>GNU General Public License version 2 or later</license>
        <version>1.0.0</version>
        <description>{const}_XML_DESCRIPTION</description>
        <namespace path="src">{ns}</namespace>
        <files><folder>services</folder><folder>src</folder><folder>tmpl</folder></files>
        <languages>
            <language tag="en-GB">language/en-GB/mod_{slug}.ini</language>
            <language tag="en-GB">language/en-GB/mod_{slug}.sys.ini</language>
        </languages>
        <config>
            <fields name="params">
                <fieldset name="basic">
                    <field name="{param}" type="text" label="{const}_PARAM_LABEL" default="{default}" />
                </fieldset>
            </fields>
        </config>
    </extension>
    """)

    w(base / "services/provider.php", f"""\
    <?php
    defined('_JEXEC') or die;
    use Joomla\\CMS\\Extension\\Service\\Provider\\Module;
    use Joomla\\CMS\\Extension\\Service\\Provider\\ModuleDispatcherFactory;
    use Joomla\\DI\\Container;
    use Joomla\\DI\\ServiceProviderInterface;
    return new class () implements ServiceProviderInterface {{
        public function register(Container $container): void {{
            $container->registerServiceProvider(new ModuleDispatcherFactory('\\\\{ns}'));
            $container->registerServiceProvider(new Module());
        }}
    }};
    """)

    w(base / "src/Dispatcher/Dispatcher.php", f"""\
    <?php
    namespace {ns}\\Site\\Dispatcher;
    use Joomla\\CMS\\Dispatcher\\AbstractModuleDispatcher;
    defined('_JEXEC') or die;
    class Dispatcher extends AbstractModuleDispatcher {{
        protected function getLayoutData(): array {{
            $data = parent::getLayoutData();
            $data['value'] = $data['params']->get('{param}', '{default}');
            return $data;
        }}
    }}
    """)

    w(base / "tmpl/default.php", f"""\
    <?php defined('_JEXEC') or die; ?>
    <div class="mod-{slug}"><p class="mod-{slug}__value"><?php echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); ?></p></div>
    """)

    w(base / f"language/en-GB/mod_{slug}.ini", f"{const}=\"{title}\"\n{const}_XML_DESCRIPTION=\"{desc}\"\n{const}_PARAM_LABEL=\"Display text\"\n")
    w(base / f"language/en-GB/mod_{slug}.sys.ini", f"{const}=\"{title}\"\n{const}_XML_DESCRIPTION=\"{desc}\"\n")


def create_plugin(root: Path, vendor: str, group: str, element: str, title: str, desc: str) -> None:
    class_base = element[0].upper() + element[1:]
    ns = f"{vendor}\\Plugin\\{group.title()}\\{class_base}"
    pkg = f"plg_{group}_{element}"
    base = root / "extensions" / pkg

    w(base / f"{pkg}.xml", f"""\
    <?xml version="1.0" encoding="utf-8"?>
    <extension type="plugin" group="{group}" method="upgrade">
        <name>{pkg}</name>
        <element>{element}</element>
        <author>{vendor}</author>
        <creationDate>2025-06-25</creationDate>
        <copyright>(C) 2025 {vendor}</copyright>
        <license>GNU General Public License version 2 or later</license>
        <version>1.0.0</version>
        <description>PLG_{group.upper()}_{element.upper()}_XML_DESCRIPTION</description>
        <namespace path="src">{ns}</namespace>
        <files>
            <folder plugin="{element}">services</folder>
            <folder>src</folder>
        </files>
        <languages>
            <language tag="en-GB">language/en-GB/{pkg}.ini</language>
            <language tag="en-GB">language/en-GB/{pkg}.sys.ini</language>
        </languages>
    </extension>
    """)

    w(base / "services/provider.php", f"""\
    <?php
    defined('_JEXEC') or die;
    use Joomla\\CMS\\Extension\\PluginInterface;
    use Joomla\\CMS\\Factory;
    use Joomla\\CMS\\Plugin\\PluginHelper;
    use Joomla\\DI\\Container;
    use Joomla\\DI\\ServiceProviderInterface;
    use {ns}\\Extension\\{class_base};
    return new class () implements ServiceProviderInterface {{
        public function register(Container $container): void {{
            $container->set(PluginInterface::class, function (Container $container) {{
                $plugin = new {class_base}((array) PluginHelper::getPlugin('{group}', '{element}'));
                $plugin->setApplication(Factory::getApplication());
                return $plugin;
            }});
        }}
    }};
    """)

    if group == "system":
        body = f"""\
        public static function getSubscribedEvents(): array {{ return ['onAfterInitialise' => 'onAfterInitialise']; }}
        public function onAfterInitialise(): void {{
            $app = $this->getApplication();
            if (!$app instanceof CMSApplicationInterface || !$app->isClient('site')) return;
            $app->setHeader('X-{vendor}-Plugin', '{element}', true);
        }}"""
    else:
        body = f"""\
        public static function getSubscribedEvents(): array {{ return ['onContentPrepare' => 'onContentPrepare']; }}
        public function onContentPrepare(Event $event): void {{
            $context = $event->getArgument('0');
            $article = $event->getArgument('1');
            if (!\\is_object($article) || !isset($article->text) || $context !== 'com_content.article') return;
            $article->text .= '<p class="{vendor.lower()}-{element}"><em>' . Text::_('PLG_{group.upper()}_{element.upper()}_MSG') . '</em></p>';
        }}"""

    imports = "use Joomla\\CMS\\Application\\CMSApplicationInterface;\n" if group == "system" else "use Joomla\\CMS\\Language\\Text;\nuse Joomla\\Event\\Event;\n"
    w(base / f"src/Extension/{class_base}.php", f"""\
    <?php
    namespace {ns}\\Extension;
    {imports}use Joomla\\CMS\\Plugin\\CMSPlugin;
    use Joomla\\Event\\SubscriberInterface;
    defined('_JEXEC') or die;
    class {class_base} extends CMSPlugin implements SubscriberInterface {{
        protected $autoloadLanguage = true;
        {body}
    }}
    """)

    const = f"PLG_{group.upper()}_{element.upper()}"
    w(base / f"language/en-GB/{pkg}.ini", f"{const}=\"{title}\"\n{const}_XML_DESCRIPTION=\"{desc}\"\n{const}_MSG=\"Added by {title}.\"\n")
    w(base / f"language/en-GB/{pkg}.sys.ini", f"{const}=\"{title}\"\n{const}_XML_DESCRIPTION=\"{desc}\"\n")


def write_scripts(root: Path, cfg: dict) -> None:
    scripts = root / "scripts"
    components = " ".join(f"com_{s[0]}" for s in cfg["components"])
    modules = " ".join(f"mod_{s[0]}" for s in cfg["modules"])
    plugins = " ".join(f"plg_{s[0]}_{s[1]}" for s in cfg["plugins"])
    plugin_elements = ", ".join(f"'{s[1]}'" for s in cfg["plugins"])

    build = f"""#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
EXT="$ROOT/extensions"
OUT="$ROOT/packages"
TMP="$ROOT/.build"
rm -rf "$OUT" "$TMP"
mkdir -p "$OUT" "$TMP"

build_component() {{
  local name="$1"
  local stage="$TMP/$name"
  rm -rf "$stage"
  cp -R "$EXT/$name/." "$stage"
  (cd "$stage" && zip -qr "$OUT/${{name}}.zip" .)
}}

build_module() {{
  local name="$1"
  local stage="$TMP/$name"
  rm -rf "$stage"
  cp -R "$EXT/$name/." "$stage"
  (cd "$stage" && zip -qr "$OUT/${{name}}.zip" .)
}}

build_plugin() {{
  local src_dir="$1"
  local element="$2"
  local stage="$TMP/$element"
  local src="$EXT/$src_dir"
  rm -rf "$stage"
  mkdir -p "$stage"
  cp -R "$src/services" "$src/src" "$src/language" "$stage/"
  cp "$src/$src_dir.xml" "$stage/$element.xml"
  (cd "$stage" && zip -qr "$OUT/$src_dir.zip" .)
}}

for c in {components}; do build_component "$c"; done
for m in {modules}; do build_module "$m"; done
"""
    for g, el, *_ in cfg["plugins"]:
        build += f'build_plugin plg_{g}_{el} {el}\n'
    build += 'echo "Built packages in $OUT:"\nls -1 "$OUT"\n'

    packages = " ".join(
        [f"com_{s[0]}.zip" for s in cfg["components"]]
        + [f"mod_{s[0]}.zip" for s in cfg["modules"]]
        + [f"plg_{s[0]}_{s[1]}.zip" for s in cfg["plugins"]]
    )

    install = f"""#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
COMPOSE="docker compose -f $ROOT/compose.yaml"
install_package() {{
  local package="$1"
  echo "Installing $package..."
  $COMPOSE exec -T joomla bash -c "
    cp /packages/$package /var/www/html/tmp/
    chown www-data:www-data /var/www/html/tmp/$package
    php /var/www/html/cli/joomla.php extension:install --path=/var/www/html/tmp/$package
  "
}}
"$ROOT/scripts/build-packages.sh"
$COMPOSE up -d --force-recreate joomla
for i in $(seq 1 60); do
  $COMPOSE exec -T joomla test -f /var/www/html/configuration.php && break
  [ "$i" -eq 60 ] && echo "Timed out" >&2 && exit 1
  sleep 5
done
for package in {packages}; do install_package "$package"; done
$COMPOSE exec -T db mysql -ujoomla -pjoomla joomla -e \\
  "UPDATE joom_extensions SET enabled=1 WHERE element IN ({plugin_elements});" 2>/dev/null || true
"$ROOT/scripts/configure-site.sh"
echo "Site: http://localhost:{cfg['port']}"
echo "Admin: admin / admin12345678"
"""

    w(scripts / "build-packages.sh", build)
    w(scripts / "install-extensions.sh", install)
    for script in (scripts / "build-packages.sh", scripts / "install-extensions.sh"):
        script.chmod(script.stat().st_mode | stat.S_IXUSR | stat.S_IXGRP | stat.S_IXOTH)


def write_project_files(root: Path, cfg: dict) -> None:
    vp = cfg["volume_prefix"]
    w(root / "compose.yaml", f"""\
    services:
      joomla:
        image: joomla:5.4-apache
        restart: unless-stopped
        ports:
          - "{cfg['port']}:80"
        environment:
          JOOMLA_DB_HOST: db
          JOOMLA_DB_USER: joomla
          JOOMLA_DB_PASSWORD: joomla
          JOOMLA_DB_NAME: joomla
          JOOMLA_SITE_NAME: {cfg['site_name']}
          JOOMLA_ADMIN_USER: Site Admin
          JOOMLA_ADMIN_USERNAME: admin
          JOOMLA_ADMIN_PASSWORD: admin12345678
          JOOMLA_ADMIN_EMAIL: admin@example.com
        volumes:
          - {vp}_site:/var/www/html
          - ./packages:/packages:ro
        depends_on:
          db:
            condition: service_healthy
        networks:
          - {vp}_network
      db:
        image: mysql:8.0
        restart: unless-stopped
        environment:
          MYSQL_DATABASE: joomla
          MYSQL_USER: joomla
          MYSQL_PASSWORD: joomla
          MYSQL_RANDOM_ROOT_PASSWORD: "1"
        volumes:
          - {vp}_db:/var/lib/mysql
        healthcheck:
          test: ["CMD", "mysqladmin", "ping", "-h", "localhost", "-ujoomla", "-pjoomla"]
          interval: 5s
          timeout: 5s
          retries: 20
        networks:
          - {vp}_network
    volumes:
      {vp}_site:
      {vp}_db:
    networks:
      {vp}_network:
    """)

    w(root / ".gitignore", "packages/*.zip\n.build/\n.DS_Store\n")

    comp_rows = "\n".join(f"| `com_{s[0]}` | {s[3]} |" for s in cfg["components"])
    mod_rows = "\n".join(f"| `mod_{s[0]}` | {s[1]} |" for s in cfg["modules"])
    plg_rows = "\n".join(f"| `plg_{s[0]}_{s[1]}` | {s[0]} | {s[2]} |" for s in cfg["plugins"])

    w(root / "README.md", f"""\
    # {cfg['site_name']} Joomla Project

    {cfg['description']}

    ## Quick start

    ```bash
    chmod +x scripts/*.sh
    ./scripts/install-extensions.sh
    ```

    - Site: http://localhost:{cfg['port']}
    - Admin: http://localhost:{cfg['port']}/administrator
    - Login: `admin` / `admin12345678`

    ## Components

    | Extension | Description |
    |-----------|-------------|
    {comp_rows}

    ## Modules

    | Extension | Description |
    |-----------|-------------|
    {mod_rows}

    ## Plugins

    | Extension | Group | Description |
    |-----------|-------|-------------|
    {plg_rows}
    """)


def scaffold(key: str) -> Path:
    cfg = PROJECTS[key]
    root = DEV_ROOT / cfg["dir"]
    if root.exists():
        import shutil
        shutil.rmtree(root)
    root.mkdir(parents=True)

    for slug, title, desc, heading in cfg["components"]:
        create_component(root, cfg["vendor"], slug, title, desc, heading)
    for slug, title, desc, param, default in cfg["modules"]:
        create_module(root, cfg["vendor"], slug, title, desc, param, default)
    for group, element, title, desc in cfg["plugins"]:
        create_plugin(root, cfg["vendor"], group, element, title, desc)

    write_scripts(root, cfg)
    write_project_files(root, cfg)
    return root


def main() -> None:
    parser = argparse.ArgumentParser()
    parser.add_argument("project", choices=PROJECTS.keys(), nargs="*", default=list(PROJECTS.keys()))
    args = parser.parse_args()
    for key in args.project:
        path = scaffold(key)
        print(f"Scaffolded {path}")


if __name__ == "__main__":
    main()
