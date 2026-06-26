<?php

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/** @var string $quote */
/** @var string $author */
/** @var bool $showAuthor */
?>
<blockquote class="mod-quote">
    <p class="mod-quote__text"><?php echo htmlspecialchars($quote, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php if ($showAuthor) : ?>
        <footer class="mod-quote__author">— <?php echo htmlspecialchars($author, ENT_QUOTES, 'UTF-8'); ?></footer>
    <?php endif; ?>
    <span class="mod-quote__label"><?php echo Text::_('MOD_QUOTE_LABEL'); ?></span>
</blockquote>
