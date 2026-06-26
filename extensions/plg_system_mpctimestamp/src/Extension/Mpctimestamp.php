<?php

namespace Mpc\Plugin\System\Mpctimestamp\Extension;

use Joomla\CMS\Application\CMSApplicationInterface;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;

defined('_JEXEC') or die;

class Mpctimestamp extends CMSPlugin implements SubscriberInterface
{
    protected $autoloadLanguage = true;

    public static function getSubscribedEvents(): array
    {
        return [
            'onAfterRender' => 'onAfterRender',
        ];
    }

    public function onAfterRender(): void
    {
        $app = $this->getApplication();

        if (!$app instanceof CMSApplicationInterface || !$app->isClient('site')) {
            return;
        }

        $body = $app->getBody();

        if (!str_contains($body, '</head>')) {
            return;
        }

        $timestamp = (new \DateTimeImmutable('now'))->format('c');
        $meta = '<meta name="mpc-rendered" content="' . htmlspecialchars($timestamp, ENT_QUOTES, 'UTF-8') . '" />' . "\n";
        $app->setBody(str_replace('</head>', $meta . '</head>', $body, $count));
    }
}
