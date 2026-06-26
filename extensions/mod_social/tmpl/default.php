<?php

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/** @var array $links */
?>
<nav class="mod-social" aria-label="<?php echo Text::_('MOD_SOCIAL_ARIA_LABEL'); ?>">
    <ul class="mod-social__list">
        <?php foreach ($links as $link) : ?>
            <?php if (!empty($link['url'])) : ?>
                <li>
                    <a href="<?php echo htmlspecialchars($link['url'], ENT_QUOTES, 'UTF-8'); ?>" rel="noopener noreferrer" target="_blank">
                        <?php echo htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                </li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>
</nav>
