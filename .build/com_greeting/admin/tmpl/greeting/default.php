<?php

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;

/** @var \Mpc\Component\Greeting\Administrator\View\Greeting\HtmlView $this */
?>
<div class="com-greeting-admin">
    <h1><?php echo HTMLHelper::_('string.truncate', $this->message, 200); ?></h1>
    <p><?php echo Text::_('COM_GREETING_ADMIN_DESC'); ?></p>
</div>
