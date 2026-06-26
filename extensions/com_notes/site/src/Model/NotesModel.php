<?php

namespace Mpc\Component\Notes\Site\Model;

use Joomla\CMS\MVC\Model\BaseModel;

defined('_JEXEC') or die;

class NotesModel extends BaseModel
{
    public function getItems()
    {
        return [
            (object) ['id' => 1, 'title' => 'Welcome note', 'body' => 'Notes component installed successfully.'],
            (object) ['id' => 2, 'title' => 'Site view', 'body' => 'This list is rendered on the frontend.'],
            (object) ['id' => 3, 'title' => 'Extend me', 'body' => 'Replace sample data with a database table later.'],
        ];
    }
}
