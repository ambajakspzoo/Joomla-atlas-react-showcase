<?php

namespace Mpc\Module\Social\Site\Dispatcher;

use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;

defined('_JEXEC') or die;

class Dispatcher extends AbstractModuleDispatcher
{
    protected function getLayoutData(): array
    {
        $data = parent::getLayoutData();
        $data['links'] = [
            ['label' => 'Twitter', 'url' => $data['params']->get('twitter_url', 'https://twitter.com/')],
            ['label' => 'GitHub', 'url' => $data['params']->get('github_url', 'https://github.com/')],
            ['label' => 'LinkedIn', 'url' => $data['params']->get('linkedin_url', 'https://linkedin.com/')],
        ];

        return $data;
    }
}
