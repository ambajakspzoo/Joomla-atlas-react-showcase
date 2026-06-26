<?php

namespace Mpc\Component\Faq\Administrator\Model;

use Joomla\CMS\MVC\Model\BaseModel;

defined('_JEXEC') or die;

class FaqModel extends BaseModel
{
    public function getItems(): array
    {
        return [
            (object) ['question' => 'What is com_faq?', 'answer' => 'A sample FAQ component for Joomla 5.'],
            (object) ['question' => 'Can I edit these entries?', 'answer' => 'Replace the sample data with a database model later.'],
            (object) ['question' => 'Where is the admin view?', 'answer' => 'Components → FAQ in the administrator.'],
        ];
    }
}
