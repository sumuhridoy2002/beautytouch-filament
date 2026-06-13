<?php

namespace App\Exceptions;

use Exception;

class InsufficientStockException extends Exception
{
    public function __construct(string $message = 'Insufficient stock for one or more products.')
    {
        parent::__construct($message);
    }
}
