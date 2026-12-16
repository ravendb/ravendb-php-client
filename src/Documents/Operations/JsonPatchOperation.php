<?php

namespace RavenDB\Documents\Operations;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Http\HttpCache;
use RavenDB\Http\RavenCommand;

class JsonPatchOperation implements OperationInterface
{
    private ?string $id;
    private ?JsonPatchDocument $jsonPatchDocument;

    public function __construct(?string $id, ?JsonPatchDocument $jsonPatchDocument)
    {
        $this->id = $id;
        $this->jsonPatchDocument = $jsonPatchDocument;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getJsonPatchDocument(): ?JsonPatchDocument
    {
        return $this->jsonPatchDocument;
    }

    public function getCommand(?DocumentStoreInterface $store, ?DocumentConventions $conventions, ?HttpCache $cache, bool $returnDebugInformation = false, bool $test = false): RavenCommand
    {
        return new JsonPatchCommand($conventions, $this->id, $this->jsonPatchDocument);
    }
}
