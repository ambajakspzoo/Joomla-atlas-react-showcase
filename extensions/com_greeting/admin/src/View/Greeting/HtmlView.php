<?php

namespace Mpc\Component\Greeting\Administrator\View\Greeting;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

defined('_JEXEC') or die;

class HtmlView extends BaseHtmlView
{
    public string $message = 'Hello from com_greeting (administrator).';

    public function display($tpl = null)
    {
        parent::display($tpl);
    }
}
