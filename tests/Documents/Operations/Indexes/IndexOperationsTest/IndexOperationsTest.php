<?php

namespace tests\RavenDB\Documents\Operations\Indexes\IndexOperationsTest;

use RavenDB\Constants\ConfigurationIndexes;
use RavenDB\Documents\DataArchival\ArchivedDataProcessingBehavior;
use RavenDB\Documents\Indexes\AutoFieldIndexing;
use RavenDB\Documents\Indexes\AutoIndexDefinition;
use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Indexes\IndexDefinitionCompareDifferences;
use RavenDB\Documents\Queries\Highlighting\Highlightings;
use RavenDB\ServerWide\GetDatabaseRecordOperation;
use RavenDB\Documents\Indexes\IndexResetMode;
use RavenDB\Documents\Indexes\SearchEngineType;
use RavenDB\Documents\Operations\GetStatisticsOperation;
use RavenDB\Documents\Operations\Indexes\IndexPriorityParameters;
use RavenDB\Documents\Operations\Indexes\ResetIndexOperation;
use tests\RavenDB\Infrastructure\TestRunGuard;
use RavenDB\Documents\Indexes\IndexErrorsArray;
use RavenDB\Documents\Indexes\IndexingStatus;
use RavenDB\Documents\Indexes\IndexLockMode;
use RavenDB\Documents\Indexes\IndexPriority;
use RavenDB\Documents\Indexes\IndexStats;
use RavenDB\Documents\Operations\Indexes\DeleteIndexOperation;
use RavenDB\Documents\Operations\Indexes\DisableIndexOperation;
use RavenDB\Documents\Operations\Indexes\EnableIndexOperation;
use RavenDB\Documents\Operations\Indexes\GetIndexErrorsOperation;
use RavenDB\Documents\Operations\Indexes\GetIndexesOperation;
use RavenDB\Documents\Operations\Indexes\GetIndexesStatisticsOperation;
use RavenDB\Documents\Operations\Indexes\GetIndexingStatusOperation;
use RavenDB\Documents\Operations\Indexes\GetIndexNamesOperation;
use RavenDB\Documents\Operations\Indexes\GetIndexOperation;
use RavenDB\Documents\Operations\Indexes\GetIndexStatisticsOperation;
use RavenDB\Documents\Operations\Indexes\GetTermsOperation;
use RavenDB\Documents\Operations\Indexes\IndexHasChangedOperation;
use RavenDB\Documents\Operations\Indexes\PutIndexesOperation;
use RavenDB\Documents\Operations\Indexes\SetIndexesLockOperation;
use RavenDB\Documents\Operations\Indexes\SetIndexesPriorityOperation;
use RavenDB\Documents\Operations\Indexes\StartIndexingOperation;
use RavenDB\Documents\Operations\Indexes\StartIndexOperation;
use RavenDB\Documents\Operations\Indexes\StopIndexingOperation;
use RavenDB\Documents\Operations\Indexes\StopIndexOperation;
use RavenDB\Exceptions\Documents\Indexes\IndexCreationException;
use RavenDB\Exceptions\Documents\Indexes\IndexDeletionException;
use RavenDB\Type\StringArray;
use RavenDB\Type\StringSet;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class IndexOperationsTest extends RemoteTestBase
{
    public function testCanDeleteIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new UsersIndex())->execute($store);

            $indexNames = $store->maintenance()->send(new GetIndexNamesOperation(0, 10));

            $this->assertContains("UsersIndex", $indexNames);

            $store->maintenance()->send(new DeleteIndexOperation("UsersIndex"));

            $indexNames = $store->maintenance()->send(new GetIndexNamesOperation(0, 10));

            $this->assertEmpty($indexNames);
        } finally {
            $store->close();
        }
    }

    public function testCanDisableAndEnableIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new UsersIndex())->execute($store);

            $store->maintenance()->send(new DisableIndexOperation("UsersIndex"));

            /** @var IndexingStatus $indexingStatus */
            $indexingStatus = $store->maintenance()->send(new GetIndexingStatusOperation());

            $indexStatus = $indexingStatus->getIndexes()[0];
            $this->assertTrue($indexStatus->getStatus()->isDisabled());

            $store->maintenance()->send(new EnableIndexOperation("UsersIndex"));

            /** @var IndexingStatus $indexingStatus */
            $indexingStatus = $store->maintenance()->send(new GetIndexingStatusOperation());

            $this->assertTrue($indexingStatus->getStatus()->isRunning());

            /** @var IndexingStatus $indexingStatus */
            $indexingStatus = $store->maintenance()->send(new GetIndexingStatusOperation());

            $indexStatus = $indexingStatus->getIndexes()[0];
            $this->assertTrue($indexStatus->getStatus()->isRunning());

            $store->maintenance()->send(new DisableIndexOperation("UsersIndex", true));
            $indexStatus = $store->maintenance()->send(new GetIndexingStatusOperation())->getIndexes()[0];
            $this->assertTrue($indexStatus->getStatus()->isDisabled());

            $store->maintenance()->send(new EnableIndexOperation("UsersIndex", true));
            $indexStatus = $store->maintenance()->send(new GetIndexingStatusOperation())->getIndexes()[0];
            $this->assertTrue($indexStatus->getStatus()->isRunning());
        } finally {
            $store->close();
        }
    }

    public function testGetCanIndexes(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new UsersIndex())->execute($store);

            $indexDefinitions = $store->maintenance()->send(new GetIndexesOperation(0, 10));
            $this->assertCount(1, $indexDefinitions);

        } finally {
            $store->close();
        }
    }

    public function testGetCanIndexesStats(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new UsersIndex())->execute($store);

            $indexStats = $store->maintenance()->send(new GetIndexesStatisticsOperation());

            $this->assertCount(1, $indexStats);
        } finally {
            $store->close();
        }
    }

    public function testGetTerms(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new UsersIndex())->execute($store);

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Marcin");
                $session->store($user);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store, $store->getDatabase());

            /** @var StringArray $terms */
            $terms = $store->maintenance()->send(new GetTermsOperation("UsersIndex", "name", null));

            $this->assertCount(1, $terms);
            $this->assertContains("marcin", $terms->getArrayCopy());
        } finally {
            $store->close();
        }
    }

    public function testHasIndexChanged(): void
    {
        $store = $this->getDocumentStore();
        try {
            $index = new UsersIndex();
            $indexDef = $index->createIndexDefinition();

            $store->maintenance()->send(new PutIndexesOperation($indexDef));

            $this->assertFalse($store->maintenance()->send(new IndexHasChangedOperation($indexDef)));

            $indexDef->setMaps(StringSet::fromArray(["from users"]));
            $this->assertTrue($store->maintenance()->send(new IndexHasChangedOperation($indexDef)));
        } finally {
            $store->close();
        }
    }

    public function testCanStopStartIndexing(): void
    {
        $store = $this->getDocumentStore();
        try {
            $index = new UsersIndex();
            $indexDef = $index->createIndexDefinition();

            $store->maintenance()->send(new PutIndexesOperation($indexDef));

            $store->maintenance()->send(new StopIndexingOperation());

            /** @var IndexingStatus $indexingStatus */
            $indexingStatus = $store->maintenance()->send(new GetIndexingStatusOperation());

            $this->assertTrue($indexingStatus->getStatus()->isPaused());

            $store->maintenance()->send(new StartIndexingOperation());

            /** @var IndexingStatus $indexingStatus */
            $indexingStatus = $store->maintenance()->send(new GetIndexingStatusOperation());

            $this->assertTrue($indexingStatus->getStatus()->isRunning());
        } finally {
            $store->close();
        }
    }

    public function testCanStopStartIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            $index = new UsersIndex();
            $indexDef = $index->createIndexDefinition();

            $store->maintenance()->send(new PutIndexesOperation($indexDef));

            $store->maintenance()->send(new StopIndexOperation($indexDef->getName()));

            /** @var IndexingStatus $indexingStatus */
            $indexingStatus = $store->maintenance()->send(new GetIndexingStatusOperation());

            $this->assertTrue($indexingStatus->getStatus()->isRunning());
            $this->assertTrue($indexingStatus->getIndexes()[0]->getStatus()->isPaused());

            $store->maintenance()->send(new StartIndexOperation($indexDef->getName()));

            /** @var IndexingStatus $indexingStatus */
            $indexingStatus = $store->maintenance()->send(new GetIndexingStatusOperation());

            $this->assertTrue($indexingStatus->getStatus()->isRunning());
            $this->assertTrue($indexingStatus->getIndexes()[0]->getStatus()->isRunning());
        } finally {
            $store->close();
        }
    }

    public function testCanSetIndexLockMode(): void
    {
        $store = $this->getDocumentStore();
        try {
            $index = new UsersIndex();
            $indexDef = $index->createIndexDefinition();

            $store->maintenance()->send(new PutIndexesOperation($indexDef));

            $store->maintenance()->send(new SetIndexesLockOperation($indexDef->getName(), IndexLockMode::lockedError()));
            /** @var IndexDefinition $newIndexDef */
            $newIndexDef = $store->maintenance()->send(new GetIndexOperation($indexDef->getName()));

            $this->assertTrue($newIndexDef->getLockMode()->isLockedError());
        } finally {
            $store->close();
        }
    }

    public function testDeletingLockedErrorIndexThrowsIndexDeletionException(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new UsersIndex())->execute($store);
            $store->maintenance()->send(new SetIndexesLockOperation("UsersIndex", IndexLockMode::lockedError()));

            $this->expectException(IndexDeletionException::class);
            $store->maintenance()->send(new DeleteIndexOperation("UsersIndex"));
        } finally {
            $store->close();
        }
    }

    public function testPuttingIndexesWithClashingNamesThrowsIndexCreationException(): void
    {
        $store = $this->getDocumentStore();
        try {
            $first = new IndexDefinition();
            $first->setName("Index_With_Name_Clash");
            $first->setMaps(["from user in docs.Users select new { user.Name }"]);

            $second = new IndexDefinition();
            $second->setName("Index/With/Name/Clash");
            $second->setMaps(["from user in docs.Users select new { user.Name }"]);

            $this->expectException(IndexCreationException::class);
            $store->maintenance()->send(new PutIndexesOperation($first, $second));
        } finally {
            $store->close();
        }
    }

    public function testCanSetIndexPriority(): void
    {
        $store = $this->getDocumentStore();
        try {
            $index = new UsersIndex();
            $indexDef = $index->createIndexDefinition();

            $store->maintenance()->send(new PutIndexesOperation($indexDef));

            $store->maintenance()->send(new SetIndexesPriorityOperation($indexDef->getName(), IndexPriority::high()));

            /** @var IndexDefinition $newIndexDef */
            $newIndexDef = $store->maintenance()->send(new GetIndexOperation($indexDef->getName()));

            $this->assertTrue($newIndexDef->getPriority()->isHigh());

            $parameters = new IndexPriorityParameters();
            $parameters->setIndexNames(StringArray::fromArray([$indexDef->getName()]));
            $parameters->setPriority(IndexPriority::low());
            $store->maintenance()->send(new SetIndexesPriorityOperation($parameters));

            $newIndexDef = $store->maintenance()->send(new GetIndexOperation($indexDef->getName()));
            $this->assertTrue($newIndexDef->getPriority()->isLow());
        } finally {
            $store->close();
        }
    }

    public function testCanResetIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            $index = new UsersIndex();
            $index->execute($store);

            $session = $store->openSession();
            try {
                for ($i = 0; $i < 20; $i++) {
                    $session->store(new User());
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $stats = $store->maintenance()->send(new GetStatisticsOperation());
            $this->assertEmpty($stats->getStaleIndexes());

            $store->maintenance()->send(new StopIndexingOperation());
            $store->maintenance()->send(new ResetIndexOperation($index->getIndexName()));

            $stats = $store->maintenance()->send(new GetStatisticsOperation());
            $this->assertCount(1, $stats->getStaleIndexes());
            $this->assertEquals($index->getIndexName(), $stats->getStaleIndexes()[0]->getName());

            $store->maintenance()->send(new StartIndexingOperation());
            $this->waitForIndexing($store);

            foreach ([IndexResetMode::inPlace(), IndexResetMode::sideBySide()] as $mode) {
                $store->maintenance()->send(new ResetIndexOperation($index->getIndexName(), $mode));
                $this->waitForIndexing($store);

                $indexStats = $store->maintenance()->send(new GetIndexStatisticsOperation($index->getIndexName()));
                $this->assertEquals(20, $indexStats->getEntriesCount());
            }
        } finally {
            $store->close();
        }
    }

    public function testIndexDefinitionRoundTripsCompoundFieldsArchivalAndSchema(): void
    {
        $store = $this->getDocumentStore();
        try {
            $index = new UsersIndex();
            $index->setArchivedDataProcessingBehavior(ArchivedDataProcessingBehavior::includeArchived());
            $index->setCompoundFieldsStrings([["name", "age"]]);
            $index->setSearchEngineType(SearchEngineType::corax());

            $definition = $index->createIndexDefinition();
            $definition->setSchemaDefinitions(["Users" => '{"properties":{"name":{"maxLength":10}}}']);
            $store->maintenance()->send(new PutIndexesOperation($definition));

            /** @var IndexDefinition $fromServer */
            $fromServer = $store->maintenance()->send(new GetIndexOperation($index->getIndexName()));

            $this->assertEquals([["name", "age"]], $fromServer->getCompoundFields());
            $this->assertTrue($fromServer->getArchivedDataProcessingBehavior()->isIncludeArchived());
            $this->assertEquals("Corax", $fromServer->getConfiguration()[ConfigurationIndexes::INDEXING_STATIC_SEARCH_ENGINE_TYPE]);

            if (TestRunGuard::isServerVersionAtLeast(7, 2)) {
                $this->assertEquals('{"properties":{"name":{"maxLength":10}}}', $fromServer->getSchemaDefinitions()["Users"]);
            }

            /** @var IndexStats $stats */
            $stats = $store->maintenance()->send(new GetIndexStatisticsOperation($index->getIndexName()));
            $this->assertTrue($stats->getArchivedDataProcessingBehavior()->isIncludeArchived());
        } finally {
            $store->close();
        }
    }

    public function testCanListErrors(): void
    {
        $store = $this->getDocumentStore();
        try {
            $index = new UsersInvalidIndex();
            $indexDef = $index->createIndexDefinition();

            $store->maintenance()->send(new PutIndexesOperation($indexDef));

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName(null);
                $user->setAge(0);
                $session->store($user);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store, $store->getDatabase(), throwOnIndexErrors: false);

            $this->waitForValue(function () use ($store) {
                return count($store->maintenance()->send(new GetIndexErrorsOperation())[0]->getErrors());
            }, 1);

            $this->waitForValue(function () use ($store, $indexDef) {
                return count($store->maintenance()->send(new GetIndexErrorsOperation([$indexDef->getName()]))[0]->getErrors());
            }, 1);

            /** @var IndexErrorsArray $indexErrors */
            $indexErrors = $store->maintenance()->send(new GetIndexErrorsOperation());
            /** @var IndexErrorsArray $indexErrors */
            $perIndexErrors = $store->maintenance()->send(new GetIndexErrorsOperation(StringArray::fromArray([$indexDef->getName()])));

            $this->assertCount(1, $indexErrors);

            $this->assertCount(1, $perIndexErrors);

            $this->assertCount(1, $indexErrors[0]->getErrors());
            $this->assertCount(1, $perIndexErrors[0]->getErrors());
        } finally {
            $store->close();
        }
    }

    public function testCanGetIndexStatistics(): void
    {
        $store = $this->getDocumentStore();
        try {
            $index = new Users_Index();
            $indexDef = $index->createIndexDefinition();

            $store->maintenance()->send(new PutIndexesOperation($indexDef));

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName(null);
                $user->setAge(0);
                $session->store($user);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store, $store->getDatabase());

            /** @var IndexStats $stats */
            $stats = $store->maintenance()->send(new GetIndexStatisticsOperation($indexDef->getName()));
            $this->assertEquals(1, $stats->getEntriesCount());
            $this->assertFalse($stats->isStale());
            $this->assertFalse($stats->isInvalidIndex());
            $this->assertCount(0, $stats->getReferencedCollections());
        } finally {
            $store->close();
        }
    }

    public function testAutoIndexFieldIndexingCombinesFlags(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Marcin");
                $session->store($user);
                $session->saveChanges();

                $highlightings = new Highlightings();
                $session->query(User::class)
                    ->search("name", "marcin")
                    ->highlight("name", 128, 1, null, $highlightings)
                    ->toList();
            } finally {
                $session->close();
            }

            $getAutoIndex = function () use ($store): AutoIndexDefinition {
                $record = $store->maintenance()->server()->send(new GetDatabaseRecordOperation($store->getDatabase()));
                $autoIndexes = $record->getAutoIndexes()->getArrayCopy();
                $this->assertCount(1, $autoIndexes);
                return reset($autoIndexes);
            };

            $autoIndex = $getAutoIndex();
            $indexing = $autoIndex->getMapFields()["name"]->getIndexing();
            $searchAndHighlighting = AutoFieldIndexing::combine(AutoFieldIndexing::highlighting(), AutoFieldIndexing::search());
            $this->assertEquals("Search, Highlighting", $searchAndHighlighting->getValue());
            $this->assertTrue($indexing->hasFlag($searchAndHighlighting));
            $this->assertFalse($indexing->hasFlag(AutoFieldIndexing::exact()));

            $this->assertEquals(IndexDefinitionCompareDifferences::NONE, $autoIndex->compare($getAutoIndex()));
            $this->assertEquals(IndexDefinitionCompareDifferences::ALL, $autoIndex->compare(null));
        } finally {
            $store->close();
        }
    }

    public function testVectorFieldOptionsRoundTrip(): void
    {
        if (!TestRunGuard::isServerVersionAtLeast(7, 0)) {
            $this->markTestSkipped("Vector indexes require RavenDB 7.0 or later.");
        }

        $store = $this->getDocumentStore();
        try {
            $index = new UsersVectorIndex();
            $definition = $index->createIndexDefinition();
            $store->maintenance()->send(new PutIndexesOperation($definition));

            /** @var IndexDefinition $fromServer */
            $fromServer = $store->maintenance()->send(new GetIndexOperation($index->getIndexName()));

            $vector = $fromServer->getFields()["embedding"]->getVector();
            $this->assertTrue($vector->getSourceEmbeddingType()->isSingle());
            $this->assertTrue($vector->getDestinationEmbeddingType()->isInt8());
            $this->assertEquals(2, $vector->getDimensions());
            $this->assertEquals(8, $vector->getNumberOfEdges());
            $this->assertEquals(16, $vector->getNumberOfCandidatesForIndexing());

            $this->assertEquals(0, $definition->compare($fromServer) & IndexDefinitionCompareDifferences::REINDEX_REQUIRED_MASK);

            $vector->setDimensions(3);
            $this->assertEquals(IndexDefinitionCompareDifferences::FIELDS, $definition->compare($fromServer) & IndexDefinitionCompareDifferences::REINDEX_REQUIRED_MASK);
        } finally {
            $store->close();
        }
    }
}
