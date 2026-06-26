<?php

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/** @var string $name */
/** @var string $email */
/** @var string $phone */
?>
<div class="mod-contact">
    <h3 class="mod-contact__title"><?php echo Text::_('MOD_CONTACT_HEADING'); ?></h3>
    <dl class="mod-contact__details">
        <dt><?php echo Text::_('MOD_CONTACT_NAME'); ?></dt>
        <dd><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></dd>
        <dt><?php echo Text::_('MOD_CONTACT_EMAIL'); ?></dt>
        <dd><a href="mailto:<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></a></dd>
        <dt><?php echo Text::_('MOD_CONTACT_PHONE'); ?></dt>
        <dd><?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?></dd>
    </dl>
</div>
