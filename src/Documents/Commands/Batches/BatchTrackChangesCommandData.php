<?php

namespace RavenDB\Documents\Commands\Batches;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Session\InMemoryDocumentSessionOperations;

class BatchTrackChangesCommandData implements CommandDataInterface
{
    /**
     * @param array<string, ?string> $trackedEntities change vectors by document id
     */
    public function __construct(private readonly array $trackedEntities)
    {
    }

    public function getTrackedEntities(): array
    {
        return $this->trackedEntities;
    }

    public function getId(): ?string
    {
        return null;
    }

    public function getName(): ?string
    {
        return null;
    }

    public function getChangeVector(): ?string
    {
        return null;
    }

    public function getType(): CommandType
    {
        return CommandType::batchTrackChanges();
    }

    public function serialize(?DocumentConventions $conventions): array
    {
        return [
            'Type' => $this->getType()->getValue(),
            'TrackedEntities' => (object) $this->trackedEntities,
        ];
    }

    public function onBeforeSaveChanges(?InMemoryDocumentSessionOperations $session): void
    {
    }
}
