<?php

namespace Mpc\Component\Notes\Administrator\Model;

use Joomla\CMS\MVC\Model\BaseModel;

defined('_JEXEC') or die;

class NotesModel extends BaseModel
{
    public function getItems()
    {
        return [
            (object) ['id' => 1, 'title' => 'Welcome note', 'body' => 'Notes component installed successfully.'],
            (object) ['id' => 2, 'title' => 'Admin area', 'body' => 'Manage and preview notes from the administrator.'],
            (object) ['id' => 3, 'title' => 'Frontend', 'body' => 'The site view lists the same sample notes.'],
        ];
    }
}
