<?php

namespace Mpc\Component\Team\Site\Model;

use Joomla\CMS\MVC\Model\BaseModel;

defined('_JEXEC') or die;

class TeamModel extends BaseModel
{
    public function getItems(): array
    {
        return [
            (object) ['name' => 'Alex Morgan', 'role' => 'Project Lead'],
            (object) ['name' => 'Sam Rivera', 'role' => 'Developer'],
            (object) ['name' => 'Jordan Lee', 'role' => 'Designer'],
        ];
    }
}
