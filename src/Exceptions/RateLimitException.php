<?php

namespace RavenDB\Exceptions;

use RavenDB\Type\Duration;

class RateLimitException extends TooManyRequestsException
{
    private ?Duration $retryAfter = null;

    public function getRetryAfter(): ?Duration
    {
        return $this->retryAfter;
    }

    public function setRetryAfter(?Duration $retryAfter): void
    {
        $this->retryAfter = $retryAfter;
    }
}
