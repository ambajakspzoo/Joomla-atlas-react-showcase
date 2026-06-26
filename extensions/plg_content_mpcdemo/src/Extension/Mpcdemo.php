<?php

namespace Mpc\Plugin\Content\Mpcdemo\Extension;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\Event;
use Joomla\Event\SubscriberInterface;

defined('_JEXEC') or die;

class Mpcdemo extends CMSPlugin implements SubscriberInterface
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

        if ($context !== 'com_content.article' && $context !== 'com_content.category') {
            return;
        }

        $footer = '<p class="mpcdemo-footer"><em>' . Text::_('PLG_CONTENT_MPCDEMO_FOOTER') . '</em></p>';
        $article->text .= $footer;
    }
}
