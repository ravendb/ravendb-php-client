<?php

namespace RavenDB\Documents\Identity;

use RavenDB\Documents\DocumentStore;
use RavenDB\Type\ExtendedArrayObject;

class MultiDatabaseHiLoIdGenerator implements HiLoIdGeneratorInterface
{
    protected ?DocumentStore $store = null;

    private ?ExtendedArrayObject $generators = null;

    public function __construct(?DocumentStore $store) {
        $this->generators = new ExtendedArrayObject();
        $this->store = $store;
    }

    public function generateDocumentId(?string $database, null|string|object $collectionNameOrEntity): ?string
    {
        return $this->generatorFor($database)->generateDocumentId($collectionNameOrEntity);
    }

    private function generatorFor(?string $database): MultiTypeHiLoIdGenerator
    {
        $database = $this->store->getEffectiveDatabase($database);
        if (!$this->generators->offsetExists($database)) {
            $this->generators->offsetSet($database, $this->generateMultiTypeHiLoFunc($database));
        }

        return $this->generators->offsetGet($database);
    }

    public function generateMultiTypeHiLoFunc(?string $database): MultiTypeHiLoIdGenerator
    {
        return new MultiTypeHiLoIdGenerator($this->store, $database);
    }

    public function returnUnusedRange(): void
    {
        foreach ($this->generators as $generator) {
            $generator->returnUnusedRange();
        }
    }

    public function generateNextIdFor(?string $database, null|string|object $collectionNameOrEntity): int
    {
        return $this->generatorFor($database)->generateNextIdFor($collectionNameOrEntity);
    }
}
