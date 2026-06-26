<?php

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/** @var string $time */
?>
<div class="mod-clock">
    <span class="mod-clock__label"><?php echo Text::_('MOD_CLOCK_LABEL'); ?></span>
    <time class="mod-clock__time"><?php echo htmlspecialchars($time, ENT_QUOTES, 'UTF-8'); ?></time>
</div>
