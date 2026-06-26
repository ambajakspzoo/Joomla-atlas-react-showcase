<?php

namespace Mpc\Component\Events\Site\Model;

use Joomla\CMS\MVC\Model\BaseModel;

defined('_JEXEC') or die;

class EventsModel extends BaseModel
{
    public function getItems(): array
    {
        return [
            (object) ['title' => 'Community Day', 'date' => '2025-07-12', 'location' => 'Online'],
            (object) ['title' => 'Developer Sprint', 'date' => '2025-08-03', 'location' => 'Berlin'],
            (object) ['title' => 'Annual Review', 'date' => '2025-09-18', 'location' => 'HQ'],
        ];
    }
}
