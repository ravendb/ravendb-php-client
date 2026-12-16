<?php

namespace RavenDB\Documents\Subscriptions;

use DateTimeImmutable;
use DateTimeInterface;
use Throwable;

class SubscriptionWorkerStatus
{
    public function __construct(
        private readonly SubscriptionWorkerState $state,
        private readonly ?Throwable              $exception,
        private readonly DateTimeImmutable       $sinceUtc,
        private readonly ?DateTimeImmutable      $failingSinceUtc,
    )
    {
    }

    public function getState(): SubscriptionWorkerState
    {
        return $this->state;
    }

    public function getException(): ?Throwable
    {
        return $this->exception;
    }

    public function getSinceUtc(): DateTimeImmutable
    {
        return $this->sinceUtc;
    }

    public function getFailingSinceUtc(): ?DateTimeImmutable
    {
        return $this->failingSinceUtc;
    }

    public function __toString(): string
    {
        $text = $this->state->getValue() . " since " . $this->sinceUtc->format(DateTimeInterface::RFC3339_EXTENDED);
        if ($this->failingSinceUtc !== null) {
            $text .= ", failing since " . $this->failingSinceUtc->format(DateTimeInterface::RFC3339_EXTENDED);
        }
        if ($this->exception !== null) {
            $text .= " because of " . get_class($this->exception) . ": " . $this->exception->getMessage();
        }
        return $text;
    }
}
