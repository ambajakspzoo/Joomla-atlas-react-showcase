<?php

namespace Mpc\Component\Team\Administrator\Model;

use Joomla\CMS\MVC\Model\BaseModel;

defined('_JEXEC') or die;

class TeamModel extends BaseModel
{
    public function getItems(): array
    {
        return [
            (object) ['name' => 'Alex Morgan', 'role' => 'Project Lead', 'email' => 'alex@example.com'],
            (object) ['name' => 'Sam Rivera', 'role' => 'Developer', 'email' => 'sam@example.com'],
            (object) ['name' => 'Jordan Lee', 'role' => 'Designer', 'email' => 'jordan@example.com'],
        ];
    }
}
