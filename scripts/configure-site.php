#!/usr/bin/env php
<?php

/**
 * Configure a Joomla site after extension install: menus, modules, sample content.
 *
 * Usage: php configure-site.php <project-key>
 *   project-key: mpc | acme | nordic
 */

const _JEXEC = 1;

define('JPATH_BASE', dirname(__DIR__, 2) === '/var' ? '/var/www/html' : dirname(__DIR__));

if (!file_exists(JPATH_BASE . '/configuration.php')) {
    define('JPATH_BASE', '/var/www/html');
}

require_once JPATH_BASE . '/includes/defines.php';
require_once JPATH_BASE . '/includes/framework.php';

$container = Joomla\CMS\Factory::getContainer();
$container->alias('session', 'session.cli')
    ->alias('JSession', 'session.cli')
    ->alias(Joomla\CMS\Session\Session::class, 'session.cli')
    ->alias(Joomla\Session\Session::class, 'session.cli')
    ->alias(Joomla\Session\SessionInterface::class, 'session.cli');

$app = $container->get(Joomla\Console\Application::class);
Joomla\CMS\Factory::$application = $app;

use Joomla\CMS\Factory;
use Joomla\CMS\Table\Content;
use Joomla\CMS\Table\Menu;
use Joomla\CMS\Table\Module;
use Joomla\CMS\Table\Category;

$project = $argv[1] ?? 'mpc';

$configs = [
    'mpc' => [
        'tagline' => 'MPC Joomla — custom components, modules, and plugins.',
        'components' => [
            ['com_greeting', 'Greeting', 'greeting'],
            ['com_notes', 'Notes', 'notes'],
            ['com_faq', 'FAQ', 'faq'],
            ['com_team', 'Team', 'team'],
            ['com_events', 'Events', 'events'],
            ['com_portfolio', 'Portfolio', 'portfolio'],
        ],
        'modules' => [
            ['mod_greeting', 'top-a', 1],
            ['mod_banner', 'banner', 2],
            ['mod_clock', 'sidebar-right', 3],
            ['mod_quote', 'sidebar-right', 4],
            ['mod_social', 'footer', 5],
            ['mod_contact', 'sidebar-right', 6],
        ],
        'articles' => [
            ['Welcome to MPC Joomla', 'mpc-welcome', 'This site demonstrates MPC custom extensions. Browse the menu to explore components.'],
            ['Getting Started', 'mpc-start', 'Install extensions from the packages folder and publish modules to see them on the frontend.'],
            ['Extension Overview', 'mpc-extensions', 'Six components, six modules, and six plugins are included in this project.'],
        ],
    ],
    'acme' => [
        'tagline' => 'Acme Corp — solutions that scale with your business.',
        'components' => [
            ['com_hero', 'Hero', 'hero'],
            ['com_services', 'Services', 'services'],
            ['com_pricing', 'Pricing', 'pricing'],
            ['com_testimonials', 'Testimonials', 'testimonials'],
            ['com_blog', 'Blog', 'blog'],
            ['com_locations', 'Locations', 'locations'],
        ],
        'modules' => [
            ['mod_hero', 'top-a', 1],
            ['mod_cta', 'main-bottom', 2],
            ['mod_features', 'sidebar-right', 3],
            ['mod_partners', 'bottom-a', 4],
            ['mod_hours', 'sidebar-right', 5],
            ['mod_newsletter', 'bottom-b', 6],
        ],
        'articles' => [
            ['Acme Corp Launches New Platform', 'acme-launch', 'Acme Corp announces a new platform built for growing teams.'],
            ['Why Customers Choose Acme', 'acme-why', 'From pricing to support, Acme delivers enterprise value at every stage.'],
            ['Office Expansion in Berlin', 'acme-berlin', 'Our Berlin office is now open — visit the Locations page for details.'],
        ],
    ],
    'nordic' => [
        'tagline' => 'Nordic Labs — products, guides, and outdoor innovation.',
        'components' => [
            ['com_products', 'Products', 'products'],
            ['com_guides', 'Guides', 'guides'],
            ['com_reviews', 'Reviews', 'reviews'],
            ['com_jobs', 'Jobs', 'jobs'],
            ['com_partners', 'Partners', 'partners'],
            ['com_news', 'News', 'news'],
        ],
        'modules' => [
            ['mod_products', 'top-a', 1],
            ['mod_weather', 'top-b', 2],
            ['mod_tips', 'sidebar-right', 3],
            ['mod_searchbox', 'search', 4],
            ['mod_badges', 'footer', 5],
            ['mod_updates', 'sidebar-right', 6],
        ],
        'articles' => [
            ['New Product Line for 2025', 'nordic-products', 'Nordic Labs unveils rugged gear tested in Scandinavian conditions.'],
            ['Guide: Winter Layering Basics', 'nordic-guide', 'Learn how to layer effectively for cold-weather adventures.'],
            ['We Are Hiring Engineers', 'nordic-jobs', 'Join our team — see the Jobs page for open positions.'],
        ],
    ],
];

if (!isset($configs[$project])) {
    fwrite(STDERR, "Unknown project: $project (use mpc, acme, or nordic)\n");
    exit(1);
}

$config = $configs[$project];
$db = Factory::getDbo();

function componentId(string $element): int
{
    $db = Factory::getDbo();
    $query = $db->getQuery(true)
        ->select('extension_id')
        ->from('#__extensions')
        ->where('type = ' . $db->quote('component'))
        ->where('element = ' . $db->quote($element));
    $db->setQuery($query);

    return (int) $db->loadResult();
}

function ensureCategory(string $title, string $alias): int
{
    $db = Factory::getDbo();
    $query = $db->getQuery(true)
        ->select('id')
        ->from('#__categories')
        ->where('extension = ' . $db->quote('com_content'))
        ->where('alias = ' . $db->quote($alias));
    $db->setQuery($query);
    $id = (int) $db->loadResult();

    if ($id) {
        return $id;
    }

    $cat = new Category($db);
    $cat->title = $title;
    $cat->alias = $alias;
    $cat->extension = 'com_content';
    $cat->published = 1;
    $cat->access = 1;
    $cat->language = '*';
    $cat->parent_id = 1;
    $cat->path = $alias;
    $cat->level = 1;
    $cat->store();

    return (int) $cat->id;
}

function addMenuItem(string $component, string $title, string $alias): void
{
    $db = Factory::getDbo();
    $query = $db->getQuery(true)
        ->select('id')
        ->from('#__menu')
        ->where('client_id = 0')
        ->where('alias = ' . $db->quote($alias));
    $db->setQuery($query);

    if ($db->loadResult()) {
        echo "  Menu exists: $title\n";

        return;
    }

    $table = new Menu($db);
    $table->menutype = 'mainmenu';
    $table->title = $title;
    $table->alias = $alias;
    $table->path = $alias;
    $table->type = 'component';
    $table->link = 'index.php?option=' . $component;
    $table->published = 1;
    $table->parent_id = 1;
    $table->access = 1;
    $table->language = '*';
    $table->client_id = 0;
    $table->component_id = componentId($component);
    $table->params = '{}';
    $table->img = '';

    if (!$table->store()) {
        echo "  Menu FAILED ($title): " . $table->getError() . "\n";

        return;
    }

    echo "  Menu added: $title\n";
}

function publishModule(string $moduleName, string $position, int $ordering): void
{
    $db = Factory::getDbo();
    $query = $db->getQuery(true)
        ->select('id, title')
        ->from('#__modules')
        ->where('module = ' . $db->quote($moduleName))
        ->where('client_id = 0');
    $db->setQuery($query);
    $row = $db->loadObject();

    if (!$row) {
        echo "  Module not found: $moduleName\n";

        return;
    }

    $table = new Module($db);
    $table->load($row->id);
    $table->position = $position;
    $table->published = 1;
    $table->ordering = $ordering;
    $table->showtitle = 1;

    if (!$table->store()) {
        echo "  Module FAILED ($moduleName): " . $table->getError() . "\n";

        return;
    }

    $query = $db->getQuery(true)
        ->select('moduleid')
        ->from('#__modules_menu')
        ->where('moduleid = ' . (int) $row->id);
    $db->setQuery($query);

    if (!$db->loadResult()) {
        $db->setQuery('INSERT INTO #__modules_menu (moduleid, menuid) VALUES (' . (int) $row->id . ', 0)');
        $db->execute();
    }

    echo "  Module published: $moduleName → $position\n";
}

function addWelcomeModule(string $tagline, string $alias): void
{
    $db = Factory::getDbo();
    $title = 'Site Welcome';
    $query = $db->getQuery(true)
        ->select('id')
        ->from('#__modules')
        ->where('module = ' . $db->quote('mod_custom'))
        ->where('title = ' . $db->quote($title));
    $db->setQuery($query);

    if ($db->loadResult()) {
        return;
    }

    $content = '<div class="site-welcome"><h2>' . htmlspecialchars($tagline, ENT_QUOTES, 'UTF-8') . '</h2></div>';
    $table = new Module($db);
    $table->title = $title;
    $table->note = '';
    $table->content = $content;
    $table->ordering = 0;
    $table->position = 'main-top';
    $table->published = 1;
    $table->module = 'mod_custom';
    $table->access = 1;
    $table->showtitle = 0;
    $table->params = '{"prepare_content":"1","backgroundimage":"","layout":"_:default","moduleclass_sfx":"","cache":"1","cache_time":"900","cachemode":"static","module_tag":"div","bootstrap_size":"0","header_tag":"h3","header_class":"","style":"0"}';
    $table->client_id = 0;
    $table->language = '*';

    if (!$table->store()) {
        echo "  Welcome module FAILED: " . $table->getError() . "\n";

        return;
    }

    $db->setQuery('INSERT INTO #__modules_menu (moduleid, menuid) VALUES (' . (int) $table->id . ', 0)');
    $db->execute();
    echo "  Welcome module added\n";
}

function addArticles(array $articles, int $catid): void
{
    $userId = 0;
    $query = Factory::getDbo()->getQuery(true)
        ->select('id')
        ->from('#__users')
        ->where('username = ' . Factory::getDbo()->quote('admin'));
    Factory::getDbo()->setQuery($query);
    $userId = (int) Factory::getDbo()->loadResult() ?: 0;

    foreach ($articles as [$title, $alias, $intro]) {
        $db = Factory::getDbo();
        $query = $db->getQuery(true)
            ->select('id')
            ->from('#__content')
            ->where('alias = ' . $db->quote($alias));
        $db->setQuery($query);

        if ($db->loadResult()) {
            echo "  Article exists: $title\n";
            continue;
        }

        $article = new Content($db);
        $article->title = $title;
        $article->alias = $alias;
        $article->introtext = '<p>' . htmlspecialchars($intro, ENT_QUOTES, 'UTF-8') . '</p>';
        $article->fulltext = '';
        $article->state = 1;
        $article->catid = $catid;
        $article->created = Factory::getDate()->toSql();
        $article->created_by = $userId;
        $article->modified = Factory::getDate()->toSql();
        $article->modified_by = $userId;
        $article->access = 1;
        $article->language = '*';
        $article->metadesc = $intro;
        $article->featured = 1;
        $article->images = '{}';
        $article->urls = '{}';
        $article->attribs = '{}';
        $article->metadata = '{}';

        if (!$article->store()) {
            echo "  Article FAILED ($title): " . $article->getError() . "\n";
            continue;
        }

        $db->setQuery('INSERT IGNORE INTO #__content_frontpage (content_id, ordering) VALUES (' . (int) $article->id . ', ' . (int) $article->id . ')');
        $db->execute();
        echo "  Article added: $title\n";
    }
}

echo "Configuring site: $project\n";

$catId = ensureCategory(ucfirst($project) . ' News', $project . '-news');
echo "Category ID: $catId\n";

addWelcomeModule($config['tagline'], $project . '-welcome');

echo "Menu items:\n";
foreach ($config['components'] as [$comp, $title, $alias]) {
    addMenuItem($comp, $title, $alias);
}

echo "Modules:\n";
foreach ($config['modules'] as [$mod, $pos, $order]) {
    publishModule($mod, $pos, $order);
}

echo "Articles:\n";
addArticles($config['articles'], $catId);

// Rebuild menu nested set
$menuTable = new Menu($db);
$menuTable->rebuild();

echo "Done.\n";
