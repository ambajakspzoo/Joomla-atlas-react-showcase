<?php

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/** @var \Mpc\Component\Team\Site\View\Team\HtmlView $this */
?>
<div class="com-team">
    <h2><?php echo Text::_('COM_TEAM_SITE_HEADING'); ?></h2>
    <ul class="com-team__list">
        <?php foreach ($this->items as $item) : ?>
            <li>
                <strong><?php echo $this->escape($item->name); ?></strong>
                <span><?php echo $this->escape($item->role); ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
