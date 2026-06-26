<?php

defined('_JEXEC') or die;

/** @var string $greeting */
?>
<div class="mod-greeting">
    <p class="mod-greeting__text"><?php echo htmlspecialchars($greeting, ENT_QUOTES, 'UTF-8'); ?></p>
</div>
