<?php

namespace RavenDB\Documents\Commands\Batches;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\JsonPatchDocument;
use RavenDB\Documents\Session\InMemoryDocumentSessionOperations;
use RavenDB\Exceptions\IllegalArgumentException;

class JsonPatchCommandData implements CommandDataInterface
{
    private string $id;
    private JsonPatchDocument $jsonPatch;
    private bool $returnDocument = false;

    public function __construct(?string $id, ?JsonPatchDocument $jsonPatch)
    {
        if ($id == null) {
            throw new IllegalArgumentException("Id cannot be null");
        }

        if ($jsonPatch == null) {
            throw new IllegalArgumentException("JsonPatch cannot be null");
        }

        $this->id = $id;
        $this->jsonPatch = $jsonPatch;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return null;
    }

    public function getChangeVector(): ?string
    {
        return null;
    }

    public function getJsonPatch(): JsonPatchDocument
    {
        return $this->jsonPatch;
    }

    public function getType(): CommandType
    {
        return CommandType::jsonPatch();
    }

    public function serialize(?DocumentConventions $conventions): array
    {
        return [
            'Id' => $this->id,
            'ChangeVector' => null,
            'JsonPatch' => [
                'Operations' => $this->jsonPatch->serialize($conventions->getEntityMapper()),
            ],
            'ReturnDocument' => $this->returnDocument,
            'Type' => CommandType::JSON_PATCH,
        ];
    }

    public function onBeforeSaveChanges(?InMemoryDocumentSessionOperations $session): void
    {
        $this->returnDocument = $session->isLoaded($this->id);
    }
}
