<?php

namespace Mpc\Module\Quote\Site\Dispatcher;

use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;

defined('_JEXEC') or die;

class Dispatcher extends AbstractModuleDispatcher
{
    protected function getLayoutData(): array
    {
        $data = parent::getLayoutData();
        $quotes = [
            ['text' => 'Simplicity is the soul of efficiency.', 'author' => 'Austin Freeman'],
            ['text' => 'Make it work, make it right, make it fast.', 'author' => 'Kent Beck'],
            ['text' => 'The best way to predict the future is to invent it.', 'author' => 'Alan Kay'],
        ];

        $index = (int) (new \DateTimeImmutable('today'))->format('z') % \count($quotes);
        $quote = $quotes[$index];

        $data['quote'] = $quote['text'];
        $data['author'] = $quote['author'];
        $data['showAuthor'] = (bool) $data['params']->get('show_author', 1);

        return $data;
    }
}
