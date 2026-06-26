<?php

namespace Mpc\Module\Clock\Site\Dispatcher;

use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;

defined('_JEXEC') or die;

class Dispatcher extends AbstractModuleDispatcher
{
    protected function getLayoutData(): array
    {
        $data = parent::getLayoutData();
        $showSeconds = (bool) $data['params']->get('show_seconds', 1);
        $format = $showSeconds ? 'H:i:s' : 'H:i';

        $data['time'] = (new \DateTimeImmutable('now'))->format($format);

        return $data;
    }
}
