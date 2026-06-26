<?php

namespace Mpc\Module\Banner\Site\Dispatcher;

use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;

defined('_JEXEC') or die;

class Dispatcher extends AbstractModuleDispatcher
{
    protected function getLayoutData(): array
    {
        $data = parent::getLayoutData();
        $data['title'] = $data['params']->get('banner_title', 'Welcome to our site');
        $data['text'] = $data['params']->get('banner_text', 'This banner is rendered by mod_banner.');
        $data['style'] = $data['params']->get('banner_style', 'info');

        return $data;
    }
}
