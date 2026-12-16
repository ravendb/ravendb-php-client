<?php

namespace RavenDB\Exceptions;

use Throwable;

class UnsuccessfulRequestException extends \RuntimeException
{
    public function __construct(string $message, ?Throwable $cause = null)
    {
        $suffix = $cause === null ? ' Request to a server has failed.' : ' Request to a server has failed. Reason: ' . $cause->getMessage();
        parent::__construct($message . $suffix, 0, $cause);
    }
}
