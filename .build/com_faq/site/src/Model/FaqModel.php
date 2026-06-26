<?php

namespace Mpc\Component\Faq\Site\Model;

use Joomla\CMS\MVC\Model\BaseModel;

defined('_JEXEC') or die;

class FaqModel extends BaseModel
{
    public function getItems(): array
    {
        return [
            (object) ['question' => 'How do I add this to a menu?', 'answer' => 'Create a menu item pointing to com_faq.'],
            (object) ['question' => 'Is this multilingual?', 'answer' => 'Language files are included for en-GB.'],
            (object) ['question' => 'Who built this?', 'answer' => 'MPC custom extension for Joomla 5.'],
        ];
    }
}
