<?php

namespace App\Exceptions;

use Exception;

class statusIsNotCreatedException extends Exception
{
        public function __construct(string $message = "", int $code = 0)
    {
        return parent::__construct($message, $code);
    }
}