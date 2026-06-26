<?php

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/** @var \Mpc\Component\Portfolio\Site\View\Portfolio\HtmlView $this */
?>
<div class="com-portfolio">
    <h2><?php echo Text::_('COM_PORTFOLIO_SITE_HEADING'); ?></h2>
    <div class="com-portfolio__grid">
        <?php foreach ($this->items as $item) : ?>
            <article class="com-portfolio__item">
                <h3><?php echo $this->escape($item->title); ?></h3>
                <p><?php echo $this->escape($item->category); ?> · <?php echo $this->escape($item->year); ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</div>
