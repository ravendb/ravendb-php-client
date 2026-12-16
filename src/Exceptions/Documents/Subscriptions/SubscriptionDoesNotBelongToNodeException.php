<?php

namespace RavenDB\Exceptions\Documents\Subscriptions;

class SubscriptionDoesNotBelongToNodeException extends SubscriptionException
{
    private ?string $appropriateNode = null;
    private array $reasons = [];

    public function getAppropriateNode(): ?string
    {
        return $this->appropriateNode;
    }

    public function setAppropriateNode(?string $appropriateNode): void
    {
        $this->appropriateNode = $appropriateNode;
    }

    public function getReasons(): array
    {
        return $this->reasons;
    }

    public function setReasons(array $reasons): void
    {
        $this->reasons = $reasons;
    }
}
