<?php

namespace App\Exceptions;

use Exception;

abstract class DomainException extends Exception
{
    /**
     * Get the HTTP status code for this exception.
     */
    abstract public function getStatusCode(): int;
}
