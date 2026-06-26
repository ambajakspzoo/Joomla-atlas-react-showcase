<?php

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/** @var \Mpc\Component\Notes\Administrator\View\Notes\HtmlView $this */
?>
<div class="com-notes-admin">
    <h1><?php echo Text::_('COM_NOTES_ADMIN_HEADING'); ?></h1>
    <table class="table table-striped">
        <thead>
            <tr>
                <th><?php echo Text::_('COM_NOTES_FIELD_TITLE'); ?></th>
                <th><?php echo Text::_('COM_NOTES_FIELD_BODY'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($this->items as $item) : ?>
                <tr>
                    <td><?php echo $this->escape($item->title); ?></td>
                    <td><?php echo $this->escape($item->body); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
