<?php

namespace App\Exceptions;

use Exception;

class ResponseException extends Exception
{
    protected $extraData;

    public function __construct(string $message, int $code = 400, $extraData = null)
    {
        parent::__construct($message, $code);
        $this->extraData = $extraData;
    }

    public function getExtraData()
    {
        return $this->extraData;
    }
}
