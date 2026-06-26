<?php

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/** @var \Mpc\Component\Greeting\Site\View\Greeting\HtmlView $this */
?>
<div class="com-greeting">
    <h2><?php echo $this->message; ?></h2>
    <p><?php echo Text::_('COM_GREETING_SITE_DESC'); ?></p>
</div>
