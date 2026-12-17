<?php

namespace RavenDB\Exceptions;

class AiException extends RavenException
{
    private ?string $requestId = null;

    public function getRequestId(): ?string
    {
        return $this->requestId;
    }

    public function setRequestId(?string $requestId): void
    {
        $this->requestId = $requestId;
    }
}
