<?php

namespace RavenDB\Documents\Subscriptions;

use RavenDB\Documents\Session\MetadataDictionaryInterface;
use RavenDB\Exceptions\IllegalStateException;

class SubscriptionBatchItem
{
    public function __construct(
        private readonly string                      $id,
        private readonly string                      $changeVector,
        private readonly mixed                       $result,
        private readonly array                       $rawResult,
        private readonly array                       $rawMetadata,
        private readonly MetadataDictionaryInterface $metadata,
        private readonly ?string                     $exceptionMessage = null,
        private readonly bool                        $projection = false,
        private readonly bool                        $revision = false,
    )
    {
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getChangeVector(): string
    {
        return $this->changeVector;
    }

    public function getResult(): mixed
    {
        if ($this->exceptionMessage !== null) {
            throw new IllegalStateException(
                "Failed to process document " . $this->id . " with Change Vector " . $this->changeVector . " because:" . PHP_EOL . $this->exceptionMessage
            );
        }

        return $this->result;
    }

    public function getRawResult(): array
    {
        return $this->rawResult;
    }

    public function getRawMetadata(): array
    {
        return $this->rawMetadata;
    }

    public function getMetadata(): MetadataDictionaryInterface
    {
        return $this->metadata;
    }

    public function getExceptionMessage(): ?string
    {
        return $this->exceptionMessage;
    }

    public function isProjection(): bool
    {
        return $this->projection;
    }

    public function isRevision(): bool
    {
        return $this->revision;
    }
}
