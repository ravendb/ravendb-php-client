<?php

namespace RavenDB\Documents\Indexes;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\DataArchival\ArchivedDataProcessingBehavior;
use RavenDB\Exceptions\IllegalStateException;

class IndexDefinitionBuilder extends AbstractIndexDefinitionBuilder
{
    private ?string $map = null;
    private ?ArchivedDataProcessingBehavior $archivedDataProcessingBehavior = null;

    public function __construct(?string $indexName = null)
    {
        parent::__construct($indexName);
    }

    public function getArchivedDataProcessingBehavior(): ?ArchivedDataProcessingBehavior
    {
        return $this->archivedDataProcessingBehavior;
    }

    public function setArchivedDataProcessingBehavior(?ArchivedDataProcessingBehavior $archivedDataProcessingBehavior): void
    {
        $this->archivedDataProcessingBehavior = $archivedDataProcessingBehavior;
    }

    public function getMap(): ?string
    {
        return $this->map;
    }

    public function setMap(?string $map): void
    {
        $this->map = $map;
    }

    protected function newIndexDefinition(): IndexDefinition
    {
        return new IndexDefinition();
    }

    public function toIndexDefinition(?DocumentConventions $conventions, bool $validateMap = true): IndexDefinition
    {
        if ($this->map == null && $validateMap) {
            throw new IllegalStateException("Map is required to generate an index, you cannot create an index without a valid Map property (in index " . $this->indexName . ").");
        }

        $definition = parent::toIndexDefinition($conventions, $validateMap);
        $definition->setArchivedDataProcessingBehavior($this->archivedDataProcessingBehavior);
        return $definition;
    }

    protected function addToIndexDefinition(IndexDefinition $indexDefinition, ?DocumentConventions $conventions): void
    {
        if ($this->map == null) {
            return;
        }

        $maps = $indexDefinition->getMaps();
        $maps->append($this->map);
        $indexDefinition->setMaps($maps);
    }
}
