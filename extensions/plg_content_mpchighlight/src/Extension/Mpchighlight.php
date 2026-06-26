<?php

namespace Mpc\Plugin\Content\Mpchighlight\Extension;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\Event;
use Joomla\Event\SubscriberInterface;

defined('_JEXEC') or die;

class Mpchighlight extends CMSPlugin implements SubscriberInterface
{
    protected $autoloadLanguage = true;

    public static function getSubscribedEvents(): array
    {
        return [
            'onContentPrepare' => 'onContentPrepare',
        ];
    }

    public function onContentPrepare(Event $event): void
    {
        $context = $event->getArgument('0');
        $article = $event->getArgument('1');

        if (!\is_object($article) || !isset($article->text)) {
            return;
        }

        if ($context !== 'com_content.article') {
            return;
        }

        if (!preg_match('/<p[^>]*>.*?<\/p>/is', $article->text, $matches)) {
            return;
        }

        $highlighted = '<div class="mpc-highlight">' . $matches[0] . '</div>';
        $article->text = preg_replace('/<p[^>]*>.*?<\/p>/is', $highlighted, $article->text, 1);
    }
}
