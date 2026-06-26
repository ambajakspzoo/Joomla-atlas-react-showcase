<?php

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/** @var \Mpc\Component\Portfolio\Administrator\View\Portfolio\HtmlView $this */
?>
<div class="com-portfolio-admin">
    <h1><?php echo Text::_('COM_PORTFOLIO_ADMIN_HEADING'); ?></h1>
    <table class="table table-striped">
        <thead>
            <tr>
                <th><?php echo Text::_('COM_PORTFOLIO_FIELD_TITLE'); ?></th>
                <th><?php echo Text::_('COM_PORTFOLIO_FIELD_CATEGORY'); ?></th>
                <th><?php echo Text::_('COM_PORTFOLIO_FIELD_YEAR'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($this->items as $item) : ?>
                <tr>
                    <td><?php echo $this->escape($item->title); ?></td>
                    <td><?php echo $this->escape($item->category); ?></td>
                    <td><?php echo $this->escape($item->year); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
