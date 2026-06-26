<?php

namespace Mpc\Plugin\Content\Mpcreadtime\Extension;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\Event;
use Joomla\Event\SubscriberInterface;

defined('_JEXEC') or die;

class Mpcreadtime extends CMSPlugin implements SubscriberInterface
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

        $wpm = max(50, (int) $this->params->get('words_per_minute', 200));
        $wordCount = str_word_count(strip_tags($article->text));
        $minutes = max(1, (int) ceil($wordCount / $wpm));

        $label = Text::sprintf('PLG_CONTENT_MPCREADTIME_LABEL', $minutes);
        $badge = '<p class="mpc-readtime"><small>' . $label . '</small></p>';
        $article->text = $badge . $article->text;
    }
}
