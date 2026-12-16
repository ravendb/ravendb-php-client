<?php

namespace RavenDB\Documents\Indexes;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\DocumentStoreBase;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\Indexes\PutIndexesOperation;

class IndexCreation
{
    public static function createIndexes(
        AbstractIndexCreationTaskArray $indexes,
        ?DocumentStoreInterface $store,
        ?DocumentConventions $conventions = null,
        ?string $database = null
    ): void {
        $indexesToAdd = self::createIndexesToAdd($indexes, $conventions ?? $store->getConventions());
        if ($indexesToAdd->isEmpty()) {
            return;
        }

        $store->maintenance()
            ->forDatabase(DocumentStoreBase::getEffectiveDatabaseForStore($store, $database))
            ->send(new PutIndexesOperation($indexesToAdd));
    }

    public static function createIndexesToAdd(
        AbstractIndexCreationTaskArray $indexCreationTasks,
        DocumentConventions $conventions
    ): IndexDefinitionArray {

        $definitions = new IndexDefinitionArray();

        foreach ($indexCreationTasks as $creationTask) {

            $oldConventions = $creationTask->getConventions();

            try {
                $creationTask->setConventions($conventions);
                $definition = $creationTask->createIndexDefinition();
                $definition->setName($creationTask->getIndexName());
                $definition->setPriority($creationTask->getPriority() ?? IndexPriority::normal());
                $definition->setState($creationTask->getState() ?? IndexState::normal());

                $definitions->append($definition);
            } finally {
                $creationTask->setConventions($oldConventions);
            }
        }

        return $definitions;
    }
}
