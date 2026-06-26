<?php

namespace Mpc\Module\Contact\Site\Dispatcher;

use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;

defined('_JEXEC') or die;

class Dispatcher extends AbstractModuleDispatcher
{
    protected function getLayoutData(): array
    {
        $data = parent::getLayoutData();
        $data['name'] = $data['params']->get('contact_name', 'MPC Support');
        $data['email'] = $data['params']->get('contact_email', 'support@example.com');
        $data['phone'] = $data['params']->get('contact_phone', '+1 555 0100');

        return $data;
    }
}
