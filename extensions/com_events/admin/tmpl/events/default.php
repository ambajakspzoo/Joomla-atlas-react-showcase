<?php

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/** @var \Mpc\Component\Events\Administrator\View\Events\HtmlView $this */
?>
<div class="com-events-admin">
    <h1><?php echo Text::_('COM_EVENTS_ADMIN_HEADING'); ?></h1>
    <table class="table table-striped">
        <thead>
            <tr>
                <th><?php echo Text::_('COM_EVENTS_FIELD_TITLE'); ?></th>
                <th><?php echo Text::_('COM_EVENTS_FIELD_DATE'); ?></th>
                <th><?php echo Text::_('COM_EVENTS_FIELD_LOCATION'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($this->items as $item) : ?>
                <tr>
                    <td><?php echo $this->escape($item->title); ?></td>
                    <td><?php echo $this->escape($item->date); ?></td>
                    <td><?php echo $this->escape($item->location); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
