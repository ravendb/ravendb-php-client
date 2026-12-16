<?php

namespace RavenDB\Documents\Identity;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\DocumentStore;
use RavenDB\Type\Collection;
use RavenDB\Utils\StringUtils;

/**
 *  Generate a hilo ID for each given type
 */

class MultiTypeHiLoIdGenerator
{
    private ?Collection $idGeneratorsByTag = null;
    protected ?DocumentStore $store;
    protected ?string $dbName;
    protected ?DocumentConventions $conventions;
    private string $identityPartsSeparator;

    public function __construct(?DocumentStore $store, ?string $dbName)
    {
        $this->idGeneratorsByTag = new Collection();

        $this->store = $store;
        $this->dbName = $dbName;
        $this->conventions = $store->getRequestExecutor($dbName)->getConventions();
        $this->identityPartsSeparator = $this->conventions->getIdentityPartsSeparator();
    }

    public function generateDocumentId(null|string|object $collectionNameOrEntity): ?string
    {
        $identityPartsSeparator = $this->conventions->getIdentityPartsSeparator();
        if ($this->identityPartsSeparator != $identityPartsSeparator) {
            $this->maybeRefresh($identityPartsSeparator);
        }

        $collectionName = $this->collectionNameOf($collectionNameOrEntity);
        if (StringUtils::isEmpty($collectionName)) {
            return null;
        }

        return $this->generatorFor($collectionName)->generateDocumentId(is_object($collectionNameOrEntity) ? $collectionNameOrEntity : null);
    }

    private function collectionNameOf(null|string|object $collectionNameOrEntity): ?string
    {
        if (is_object($collectionNameOrEntity) || (is_string($collectionNameOrEntity) && class_exists($collectionNameOrEntity))) {
            return $this->conventions->getCollectionName($collectionNameOrEntity);
        }

        return $collectionNameOrEntity;
    }

    private function generatorFor(string $collectionName): HiLoIdGenerator
    {
        $tag = ($this->conventions->getTransformClassCollectionNameToDocumentIdPrefix())($collectionName);

        if (!$this->idGeneratorsByTag->offsetExists($tag)) {
            $this->idGeneratorsByTag->offsetSet($tag, $this->createGeneratorFor($tag));
        }

        return $this->idGeneratorsByTag->offsetGet($tag);
    }

    private function maybeRefresh(?string $identityPartsSeparator): void
    {
        if ($this->identityPartsSeparator == $identityPartsSeparator) {
            return;
        }

        $idGenerators = new Collection($this->idGeneratorsByTag->getArrayCopy());

        $this->idGeneratorsByTag->clear();
        $this->identityPartsSeparator = $identityPartsSeparator;

        if (!empty($idGenerators)) {
            try {
                self::returnUnusedRangeInternal($idGenerators);
            } catch (\Throwable $e) {
                // ignored
            }
        }
    }

    public function generateNextIdFor(null|string|object $collectionNameOrEntity): int
    {
        return $this->generatorFor($this->collectionNameOf($collectionNameOrEntity))->nextId();
    }

    protected function createGeneratorFor(string $tag): HiLoIdGenerator
    {
        return new HiLoIdGenerator($tag, $this->store, $this->dbName, $this->identityPartsSeparator);
    }

    public function returnUnusedRange(): void
    {
        self::returnUnusedRangeInternal($this->idGeneratorsByTag);
    }

    private static function returnUnusedRangeInternal(Collection $generators): void
    {
        foreach ($generators as $generator) {
            $generator->returnUnusedRange();
        }
    }
}
