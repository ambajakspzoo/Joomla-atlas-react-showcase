<?php

defined('_JEXEC') or die;

/** @var string $title */
/** @var string $text */
/** @var string $style */
$allowed = ['info', 'success', 'warning'];
$styleClass = \in_array($style, $allowed, true) ? $style : 'info';
?>
<div class="mod-banner mod-banner--<?php echo htmlspecialchars($styleClass, ENT_QUOTES, 'UTF-8'); ?>">
    <h3 class="mod-banner__title"><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></h3>
    <p class="mod-banner__text"><?php echo nl2br(htmlspecialchars($text, ENT_QUOTES, 'UTF-8')); ?></p>
</div>
