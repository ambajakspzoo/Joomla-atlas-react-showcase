<?php

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/** @var \Mpc\Component\Team\Administrator\View\Team\HtmlView $this */
?>
<div class="com-team-admin">
    <h1><?php echo Text::_('COM_TEAM_ADMIN_HEADING'); ?></h1>
    <table class="table table-striped">
        <thead>
            <tr>
                <th><?php echo Text::_('COM_TEAM_FIELD_NAME'); ?></th>
                <th><?php echo Text::_('COM_TEAM_FIELD_ROLE'); ?></th>
                <th><?php echo Text::_('COM_TEAM_FIELD_EMAIL'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($this->items as $item) : ?>
                <tr>
                    <td><?php echo $this->escape($item->name); ?></td>
                    <td><?php echo $this->escape($item->role); ?></td>
                    <td><?php echo $this->escape($item->email); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
