<?php

namespace Mpc\Component\Events\Administrator\Model;

use Joomla\CMS\MVC\Model\BaseModel;

defined('_JEXEC') or die;

class EventsModel extends BaseModel
{
    public function getItems(): array
    {
        return [
            (object) ['title' => 'Joomla User Group Meetup', 'date' => '2025-07-12', 'location' => 'Online'],
            (object) ['title' => 'Extension Workshop', 'date' => '2025-08-03', 'location' => 'Berlin'],
            (object) ['title' => 'Site Launch Review', 'date' => '2025-09-18', 'location' => 'HQ'],
        ];
    }
}
