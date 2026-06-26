<?php

namespace Mpc\Module\Greeting\Site\Dispatcher;

use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;

defined('_JEXEC') or die;

class Dispatcher extends AbstractModuleDispatcher
{
    protected function getLayoutData(): array
    {
        $data = parent::getLayoutData();
        $data['greeting'] = $data['params']->get('greeting_text', 'Hello from mod_greeting!');

        return $data;
    }
}
