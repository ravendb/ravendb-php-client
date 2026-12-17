<?php

namespace RavenDB\Exceptions;

use RavenDB\Constants\HttpStatusCode;

class TooManyRequestsException extends UnsuccessfulAiRequestException
{
    public function __construct(string $message = "")
    {
        parent::__construct($message, HttpStatusCode::TOO_MANY_REQUESTS);
    }
}
