<?php

namespace Mpc\Component\Greeting\Site\View\Greeting;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

defined('_JEXEC') or die;

class HtmlView extends BaseHtmlView
{
    public string $message = 'Hello from com_greeting (site frontend).';

    public function display($tpl = null)
    {
        parent::display($tpl);
    }
}
