<?php

namespace RavenDB\Documents\Subscriptions;

use Ramsey\Uuid\Uuid;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Type\Duration;

class SubscriptionWorkerOptions
{
    public const DEFAULT_SEND_BUFFER_SIZE_IN_BYTES = 32 * 1024;
    public const DEFAULT_RECEIVE_BUFFER_SIZE_IN_BYTES = 32 * 1024;

    private string $subscriptionName;
    private Duration $timeToWaitBeforeConnectionRetry;
    private Duration $connectionStreamTimeout;
    private bool $ignoreSubscriberErrors = false;
    private SubscriptionOpeningStrategy $strategy;
    private int $maxDocsPerBatch = 4096;
    private Duration $maxErroneousPeriod;
    private bool $closeWhenNoDocsLeft = false;
    private int $sendBufferSizeInBytes = self::DEFAULT_SEND_BUFFER_SIZE_IN_BYTES;
    private int $receiveBufferSizeInBytes = self::DEFAULT_RECEIVE_BUFFER_SIZE_IN_BYTES;
    private string $workerId;

    public function __construct(string $subscriptionName)
    {
        if (empty($subscriptionName)) {
            throw new IllegalArgumentException("SubscriptionName cannot be null or empty");
        }

        $this->subscriptionName = $subscriptionName;
        $this->strategy = SubscriptionOpeningStrategy::openIfFree();
        $this->timeToWaitBeforeConnectionRetry = Duration::ofSeconds(5);
        $this->connectionStreamTimeout = Duration::ofSeconds(30);
        $this->maxErroneousPeriod = Duration::ofMinutes(5);
        $this->workerId = Uuid::uuid4()->toString();
    }

    public function getSubscriptionName(): string
    {
        return $this->subscriptionName;
    }

    public function getTimeToWaitBeforeConnectionRetry(): Duration
    {
        return $this->timeToWaitBeforeConnectionRetry;
    }

    public function setTimeToWaitBeforeConnectionRetry(Duration $timeToWaitBeforeConnectionRetry): void
    {
        $this->timeToWaitBeforeConnectionRetry = $timeToWaitBeforeConnectionRetry;
    }

    public function getConnectionStreamTimeout(): Duration
    {
        return $this->connectionStreamTimeout;
    }

    public function setConnectionStreamTimeout(Duration $connectionStreamTimeout): void
    {
        if ($connectionStreamTimeout->toMillis() < 15_000) {
            throw new IllegalArgumentException("ConnectionStreamTimeout can't be smaller than 15 seconds.");
        }
        $this->connectionStreamTimeout = $connectionStreamTimeout;
    }

    public function isIgnoreSubscriberErrors(): bool
    {
        return $this->ignoreSubscriberErrors;
    }

    public function setIgnoreSubscriberErrors(bool $ignoreSubscriberErrors): void
    {
        $this->ignoreSubscriberErrors = $ignoreSubscriberErrors;
    }

    public function getStrategy(): SubscriptionOpeningStrategy
    {
        return $this->strategy;
    }

    public function setStrategy(SubscriptionOpeningStrategy $strategy): void
    {
        $this->strategy = $strategy;
    }

    public function getMaxDocsPerBatch(): int
    {
        return $this->maxDocsPerBatch;
    }

    public function setMaxDocsPerBatch(int $maxDocsPerBatch): void
    {
        $this->maxDocsPerBatch = $maxDocsPerBatch;
    }

    public function getMaxErroneousPeriod(): Duration
    {
        return $this->maxErroneousPeriod;
    }

    public function setMaxErroneousPeriod(Duration $maxErroneousPeriod): void
    {
        $this->maxErroneousPeriod = $maxErroneousPeriod;
    }

    public function isCloseWhenNoDocsLeft(): bool
    {
        return $this->closeWhenNoDocsLeft;
    }

    public function setCloseWhenNoDocsLeft(bool $closeWhenNoDocsLeft): void
    {
        $this->closeWhenNoDocsLeft = $closeWhenNoDocsLeft;
    }

    public function getSendBufferSizeInBytes(): int
    {
        return $this->sendBufferSizeInBytes;
    }

    public function setSendBufferSizeInBytes(int $sendBufferSizeInBytes): void
    {
        $this->sendBufferSizeInBytes = $sendBufferSizeInBytes;
    }

    public function getReceiveBufferSizeInBytes(): int
    {
        return $this->receiveBufferSizeInBytes;
    }

    public function setReceiveBufferSizeInBytes(int $receiveBufferSizeInBytes): void
    {
        $this->receiveBufferSizeInBytes = $receiveBufferSizeInBytes;
    }

    public function getWorkerId(): string
    {
        return $this->workerId;
    }

    public function toJson(): array
    {
        return [
            'SubscriptionName' => $this->subscriptionName,
            'TimeToWaitBeforeConnectionRetry' => $this->timeToWaitBeforeConnectionRetry->format(),
            'ConnectionStreamTimeout' => $this->connectionStreamTimeout->format(),
            'IgnoreSubscriberErrors' => $this->ignoreSubscriberErrors,
            'Strategy' => $this->strategy->getValue(),
            'MaxDocsPerBatch' => $this->maxDocsPerBatch,
            'MaxErroneousPeriod' => $this->maxErroneousPeriod->format(),
            'CloseWhenNoDocsLeft' => $this->closeWhenNoDocsLeft,
            'SendBufferSizeInBytes' => $this->sendBufferSizeInBytes,
            'ReceiveBufferSizeInBytes' => $this->receiveBufferSizeInBytes,
            'WorkerId' => $this->workerId,
        ];
    }
}
