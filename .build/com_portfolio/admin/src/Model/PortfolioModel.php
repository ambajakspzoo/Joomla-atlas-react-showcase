<?php

namespace Mpc\Component\Portfolio\Administrator\Model;

use Joomla\CMS\MVC\Model\BaseModel;

defined('_JEXEC') or die;

class PortfolioModel extends BaseModel
{
    public function getItems(): array
    {
        return [
            (object) ['title' => 'Corporate Website', 'category' => 'Web', 'year' => '2024'],
            (object) ['title' => 'Mobile App UI', 'category' => 'Design', 'year' => '2025'],
            (object) ['title' => 'E-commerce Platform', 'category' => 'Web', 'year' => '2025'],
        ];
    }
}
