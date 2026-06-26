<?php

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/** @var \Mpc\Component\Faq\Administrator\View\Faq\HtmlView $this */
?>
<div class="com-faq-admin">
    <h1><?php echo Text::_('COM_FAQ_ADMIN_HEADING'); ?></h1>
    <dl class="com-faq-admin__list">
        <?php foreach ($this->items as $item) : ?>
            <dt><?php echo $this->escape($item->question); ?></dt>
            <dd><?php echo $this->escape($item->answer); ?></dd>
        <?php endforeach; ?>
    </dl>
</div>
