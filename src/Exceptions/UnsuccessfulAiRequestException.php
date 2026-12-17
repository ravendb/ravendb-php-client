<?php

namespace RavenDB\Exceptions;

use Throwable;

class UnsuccessfulAiRequestException extends AiException
{
    private ?int $statusCode;

    public function __construct(string $message = "", ?int $statusCode = null, ?Throwable $cause = null)
    {
        parent::__construct($message, $cause);

        $this->statusCode = $statusCode;
    }

    public function getStatusCode(): ?int
    {
        return $this->statusCode;
    }

    public function setStatusCode(?int $statusCode): void
    {
        $this->statusCode = $statusCode;
    }
}
