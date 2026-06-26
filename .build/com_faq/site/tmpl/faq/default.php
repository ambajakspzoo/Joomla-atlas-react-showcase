<?php

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/** @var \Mpc\Component\Faq\Site\View\Faq\HtmlView $this */
?>
<div class="com-faq">
    <h2><?php echo Text::_('COM_FAQ_SITE_HEADING'); ?></h2>
    <dl class="com-faq__list">
        <?php foreach ($this->items as $item) : ?>
            <dt><?php echo $this->escape($item->question); ?></dt>
            <dd><?php echo $this->escape($item->answer); ?></dd>
        <?php endforeach; ?>
    </dl>
</div>
