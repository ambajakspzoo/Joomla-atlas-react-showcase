<?php

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/** @var \Mpc\Component\Notes\Site\View\Notes\HtmlView $this */
?>
<div class="com-notes">
    <h2><?php echo Text::_('COM_NOTES_SITE_HEADING'); ?></h2>
    <ul class="com-notes-list">
        <?php foreach ($this->items as $item) : ?>
            <li>
                <strong><?php echo $this->escape($item->title); ?></strong>
                <span><?php echo $this->escape($item->body); ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
