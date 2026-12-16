<?php

namespace RavenDB\Documents\Subscriptions;

use RavenDB\Type\ValueObjectInterface;

class SubscriptionWorkerState implements ValueObjectInterface
{
    private const NOT_STARTED = 'NotStarted';
    private const CONNECTING = 'Connecting';
    private const WAITING_FOR_DOCUMENTS = 'WaitingForDocuments';
    private const PROCESSING = 'Processing';
    private const RETRYING = 'Retrying';
    private const FAULTED = 'Faulted';
    private const STOPPED = 'Stopped';

    private string $value;

    public function __construct(string $value)
    {
        $this->setValue($value);
    }

    public function __toString(): string
    {
        return $this->getValue();
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function setValue(string $value): void
    {
        $this->value = $value;
    }

    public function isNotStarted(): bool
    {
        return $this->value == self::NOT_STARTED;
    }

    public static function notStarted(): SubscriptionWorkerState
    {
        return new SubscriptionWorkerState(self::NOT_STARTED);
    }

    public function isConnecting(): bool
    {
        return $this->value == self::CONNECTING;
    }

    public static function connecting(): SubscriptionWorkerState
    {
        return new SubscriptionWorkerState(self::CONNECTING);
    }

    public function isWaitingForDocuments(): bool
    {
        return $this->value == self::WAITING_FOR_DOCUMENTS;
    }

    public static function waitingForDocuments(): SubscriptionWorkerState
    {
        return new SubscriptionWorkerState(self::WAITING_FOR_DOCUMENTS);
    }

    public function isProcessing(): bool
    {
        return $this->value == self::PROCESSING;
    }

    public static function processing(): SubscriptionWorkerState
    {
        return new SubscriptionWorkerState(self::PROCESSING);
    }

    public function isRetrying(): bool
    {
        return $this->value == self::RETRYING;
    }

    public static function retrying(): SubscriptionWorkerState
    {
        return new SubscriptionWorkerState(self::RETRYING);
    }

    public function isFaulted(): bool
    {
        return $this->value == self::FAULTED;
    }

    public static function faulted(): SubscriptionWorkerState
    {
        return new SubscriptionWorkerState(self::FAULTED);
    }

    public function isStopped(): bool
    {
        return $this->value == self::STOPPED;
    }

    public static function stopped(): SubscriptionWorkerState
    {
        return new SubscriptionWorkerState(self::STOPPED);
    }
}
