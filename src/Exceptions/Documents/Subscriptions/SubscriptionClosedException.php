<?php

namespace RavenDB\Exceptions\Documents\Subscriptions;

use Throwable;

class SubscriptionClosedException extends SubscriptionException
{
    private bool $canReconnect = false;
    private bool $noDocsLeft = false;

    public function __construct(string $message = "", bool $canReconnect = false, bool $noDocsLeft = false, ?Throwable $cause = null)
    {
        parent::__construct($message, $cause);

        $this->canReconnect = $canReconnect;
        $this->noDocsLeft = $noDocsLeft;
    }

    public function isCanReconnect(): bool
    {
        return $this->canReconnect;
    }

    public function isNoDocsLeft(): bool
    {
        return $this->noDocsLeft;
    }
}
