<?php

namespace tests\RavenDB\Documents\Commands;

use RavenDB\Documents\Operations\CollectionDetails;
use RavenDB\Documents\Operations\CollectionRevisionsStatistics;
use RavenDB\Documents\Operations\CollectionStatistics;
use RavenDB\Documents\Operations\DatabaseStatistics;
use RavenDB\Documents\Operations\DetailedCollectionStatistics;
use RavenDB\Documents\Operations\DetailedDatabaseStatistics;
use RavenDB\Documents\Operations\GetCollectionRevisionsStatisticsOperation;
use RavenDB\Documents\Operations\GetCollectionStatisticsOperation;
use RavenDB\Documents\Operations\GetDetailedCollectionStatisticsOperation;
use RavenDB\Documents\Operations\GetDetailedStatisticsOperation;
use RavenDB\Documents\Operations\GetStatisticsCommand;
use RavenDB\Documents\Operations\GetStatisticsOperation;
use RavenDB\Documents\Operations\IndexInformation;
use RavenDB\Documents\Operations\Replication\GetReplicationPerformanceStatisticsCommand;
use RavenDB\Documents\Operations\Replication\GetReplicationPerformanceStatisticsOperation;
use RavenDB\Documents\Replication\ReplicationError;
use RavenDB\Documents\Replication\ReplicationPerformance;
use RavenDB\Documents\Replication\ReplicationPerformanceOperation;
use RavenDB\Documents\Session\SessionDocumentTimeSeriesInterface;
use RavenDB\Documents\Smuggler\DatabaseItemType;
use RavenDB\Documents\Smuggler\DatabaseItemTypeSet;
use RavenDB\Utils\DateUtils;
use tests\RavenDB\Infrastructure\CreateSampleDataOperation;
use tests\RavenDB\Infrastructure\Entity\Company;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\Infrastructure\TestRunGuard;
use tests\RavenDB\RemoteTestBase;

class GetStatisticsCommandTest extends RemoteTestBase
{
    public function testCanGetStats(): void
    {
        $store = $this->getDocumentStore();
        try {
            $executor = $store->getRequestExecutor();

            $sampleData = new CreateSampleDataOperation(
                DatabaseItemTypeSet::fromArray([
                    DatabaseItemType::documents(),
                    DatabaseItemType::indexes(),
                    DatabaseItemType::attachments(),
                    DatabaseItemType::revisionDocuments()
                ])
            );

            $store->maintenance()->send($sampleData);

            $this->waitForIndexing($store, $store->getDatabase(), null);

            $command = new GetStatisticsCommand();
            $executor->execute($command);

            /** @var DatabaseStatistics $stats */
            $stats = $command->getResult();
            $this->assertNotNull($stats);

            $this->assertNotNull($stats->getLastDocEtag());
            $this->assertGreaterThan(0, $stats->getLastDocEtag());

            $this->assertGreaterThanOrEqual(3, $stats->getCountOfIndexes());

            $this->assertEquals(1059, $stats->getCountOfDocuments());

            $this->assertGreaterThan(0,  $stats->getCountOfRevisionDocuments());

            $this->assertEquals(0, $stats->getCountOfDocumentsConflicts());

            $this->assertEquals(0, $stats->getCountOfConflicts());

            $this->assertEquals(17, $stats->getCountOfUniqueAttachments());

            $this->assertNotEmpty($stats->getDatabaseChangeVector());

            $this->assertNotEmpty($stats->getDatabaseId());

            $this->assertNotEmpty($stats->getPager());

            $this->assertNotNull($stats->getLastIndexingTime());

            $this->assertNotNull($stats->getIndexes());
            $this->assertNotNull($stats->getSizeOnDisk()->getHumaneSize());
            $this->assertNotNull($stats->getSizeOnDisk()->getSizeInBytes());

            /** @var IndexInformation $indexInformation */
            foreach ($stats->getIndexes() as $indexInformation) {
                $this->assertNotNull($indexInformation->getName());
                $this->assertFalse($indexInformation->isStale());
                $this->assertNotNull($indexInformation->getState());
                $this->assertNotNull($indexInformation->getLockMode());
                $this->assertNotNull($indexInformation->getPriority());
                $this->assertNotNull($indexInformation->getType());
                $this->assertNotNull($indexInformation->getLastIndexingTime());
            }
        } finally {
            $store->close();
        }
    }

    public function testCanGetStatsForCountersAndTimeSeries(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new User(), "users/1");

                $session->countersFor("users/1")
                        ->increment("c1");

                $session->countersFor("users/1")
                        ->increment("c2");

                $tsf = $session->timeSeriesFor("users/1", "Heartrate");
                $tsf->append(DateUtils::now(), 70);
                $tsf->append(DateUtils::addMinutes(DateUtils::now(), 1), 20);

                $session->saveChanges();
            } finally {
                $session->close();
            }

            /** @var DatabaseStatistics $statistics */
            $statistics = $store->maintenance()->send(new GetStatisticsOperation());

            $this->assertEquals(1, $statistics->getCountOfCounterEntries());
            $this->assertEquals(1, $statistics->getCountOfTimeSeriesSegments());
        } finally {
            $store->close();
        }
    }

    public function testCanGetCollectionStatisticsCounts(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new User(), "users/1");
                $session->store(new User(), "users/2");
                $session->countersFor("users/1")->increment("c1");
                $session->timeSeriesFor("users/1", "Heartrate")->append(DateUtils::now(), 70);
                $session->advanced()->attachments()->store("users/1", "a1", "abc");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->delete("users/2");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            /** @var CollectionStatistics $collectionStats */
            $collectionStats = $store->maintenance()->send(new GetCollectionStatisticsOperation());
            $this->assertEquals(1, $collectionStats->getCountOfDocuments());
            $this->assertEquals(1, $collectionStats->getCountOfAttachments());
            $this->assertEquals(1, $collectionStats->getCountOfCounterEntries());
            $this->assertEquals(1, $collectionStats->getCountOfTimeSeriesSegments());
            $this->assertGreaterThan(0, $collectionStats->getCountOfTombstones());
            $this->assertEquals(0, $collectionStats->getCountOfRevisionDocuments());
            $this->assertEquals(0, $collectionStats->getCountOfDocumentsConflicts());
            $this->assertEquals(0, $collectionStats->getCountOfTimeSeriesDeletedRanges());

            /** @var DetailedCollectionStatistics $detailedStats */
            $detailedStats = $store->maintenance()->send(new GetDetailedCollectionStatisticsOperation());
            $this->assertEquals(1, $detailedStats->getCountOfAttachments());
            $this->assertEquals(1, $detailedStats->getCountOfCounterEntries());
            $this->assertEquals(1, $detailedStats->getCountOfTimeSeriesSegments());
            $this->assertGreaterThan(0, $detailedStats->getCountOfTombstones());

            /** @var CollectionDetails $users */
            $users = $detailedStats->getCollections()["Users"];
            $this->assertEquals(1, $users->getCountOfDocuments());
            $this->assertEquals(1, $users->getCountOfTombstones());
            $this->assertEquals(0, $users->getCountOfRevisions());
            $this->assertEquals(1, $users->getCountOfCounterEntries());
            $this->assertEquals(1, $users->getCountOfTimeSeriesSegments());
            $this->assertEquals(0, $users->getCountOfTimeSeriesDeletedRanges());
            $this->assertGreaterThan(0, $users->getCounterEntriesSize()->getSizeInBytes());
            $this->assertGreaterThan(0, $users->getTimeSeriesSegmentsSize()->getSizeInBytes());
            $this->assertNotNull($users->getTimeSeriesDeletedRangesSize());

            if (version_compare(TestRunGuard::getServerVersionAsString(), '7.2', '>=')) {
                /** @var DetailedDatabaseStatistics $databaseStats */
                $databaseStats = $store->maintenance()->send(new GetDetailedStatisticsOperation());
                $this->assertEquals(0, $databaseStats->getCountOfRemoteAttachments());
            }
        } finally {
            $store->close();
        }
    }

    public function testCanGetCollectionRevisionsStatistics(): void
    {
        if (version_compare(TestRunGuard::getServerVersionAsString(), '7.0', '<')) {
            $this->markTestSkipped("Collection revisions statistics require RavenDB 7.0 or later.");
        }

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new User(), "users/1");
                $session->store(new Company(), "companies/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->advanced()->revisions()->forceRevisionCreationFor("users/1");
                $session->advanced()->revisions()->forceRevisionCreationFor("companies/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            /** @var CollectionRevisionsStatistics $stats */
            $stats = $store->maintenance()->send(new GetCollectionRevisionsStatisticsOperation());
            $this->assertEquals(2, $stats->getCountOfRevisions());
            $this->assertEquals(1, $stats->getCollections()["Users"]);
            $this->assertEquals(1, $stats->getCollections()["Companies"]);
        } finally {
            $store->close();
        }
    }

    public function testCanGetReplicationPerformanceStatistics(): void
    {
        $store = $this->getDocumentStore();
        try {
            /** @var ReplicationPerformance $stats */
            $stats = $store->maintenance()->send(new GetReplicationPerformanceStatisticsOperation());
            $this->assertCount(0, $stats->getOutgoing());
            $this->assertCount(0, $stats->getIncoming());
        } finally {
            $store->close();
        }
    }

    public function testReplicationPerformanceStatisticsDeserializeDetailsAndErrors(): void
    {
        $performance = '{"Id":1,"Started":"2026-01-01T10:00:00.0000000Z","DurationInMs":12.5,'
            . '"Details":{"Name":"Replication","DurationInMs":12.5,"Operations":[{"Name":"Storage/Read","DurationInMs":3.25,"Operations":[]}]},'
            . '"Errors":[{"Error":"Connection refused","Timestamp":"2026-01-01T10:00:01.0000000Z"}]}';

        $command = new GetReplicationPerformanceStatisticsCommand();
        $command->setResponse(
            '{"Outgoing":[{"Destination":"http://destination","Performance":[' . $performance . ']}],'
            . '"Incoming":[{"Source":"http://source","Performance":[' . $performance . ']}]}',
            false
        );

        /** @var ReplicationPerformance $stats */
        $stats = $command->getResult();
        foreach ([$stats->getOutgoing()[0]->getPerformance()[0], $stats->getIncoming()[0]->getPerformance()[0]] as $batch) {
            $details = $batch->getDetails();
            $this->assertInstanceOf(ReplicationPerformanceOperation::class, $details);
            $this->assertEquals("Replication", $details->getName());
            $this->assertInstanceOf(ReplicationPerformanceOperation::class, $details->getOperations()[0]);
            $this->assertEquals("Storage/Read", $details->getOperations()[0]->getName());
            $this->assertEquals(3.25, $details->getOperations()[0]->getDurationInMs());

            $this->assertCount(1, $batch->getErrors());
            $this->assertInstanceOf(ReplicationError::class, $batch->getErrors()[0]);
            $this->assertEquals("Connection refused", $batch->getErrors()[0]->getError());
            $this->assertNotNull($batch->getErrors()[0]->getTimestamp());
        }
    }
}
