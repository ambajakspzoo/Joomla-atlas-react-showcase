<?php

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/** @var \Mpc\Component\Events\Site\View\Events\HtmlView $this */
?>
<div class="com-events">
    <h2><?php echo Text::_('COM_EVENTS_SITE_HEADING'); ?></h2>
    <ul class="com-events__list">
        <?php foreach ($this->items as $item) : ?>
            <li>
                <strong><?php echo $this->escape($item->title); ?></strong>
                <span><?php echo $this->escape($item->date); ?> — <?php echo $this->escape($item->location); ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
