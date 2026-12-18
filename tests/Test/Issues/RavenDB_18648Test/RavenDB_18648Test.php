<?php

namespace tests\RavenDB\Test\Issues\RavenDB_18648Test;

use RavenDB\Documents\Operations\EssentialDatabaseStatistics;
use RavenDB\Documents\Operations\EssentialIndexInformation;
use RavenDB\Documents\Operations\GetEssentialStatisticsOperation;
use RavenDB\Extensions\JsonExtensions;
use RavenDB\Utils\DateUtils;
use tests\RavenDB\Infrastructure\Entity\Company;
use tests\RavenDB\RemoteTestBase;

class RavenDB_18648Test extends RemoteTestBase
{
    public function testCanGetEssentialDatabaseStatistics(): void
    {
        $store = $this->getDocumentStore();
        try {
            /** @var EssentialDatabaseStatistics $stats */
            $stats = $store->maintenance()->send(new GetEssentialStatisticsOperation());
            $this->assertEquals(0, $stats->getCountOfAttachments());
            $this->assertEquals(0, $stats->getCountOfConflicts());
            $this->assertEquals(0, $stats->getCountOfCounterEntries());
            $this->assertEquals(0, $stats->getCountOfDocuments());
            $this->assertEquals(0, $stats->getCountOfDocumentsConflicts());
            $this->assertEquals(0, $stats->getCountOfIndexes());
            $this->assertEquals(0, $stats->getCountOfRevisionDocuments());
            $this->assertEquals(0, $stats->getCountOfTimeSeriesSegments());
            $this->assertEquals(0, $stats->getCountOfTombstones());
            $this->assertCount(0, $stats->getIndexes());

            $session = $store->openSession();
            try {
                for ($i = 0; $i < 20; $i++) {
                    $company = new Company();
                    $session->store($company);
                    $session->timeSeriesFor($company, "TS")->append(DateUtils::now(), 1);
                    $session->countersFor($company)->increment("CTR", 1);
                    $session->advanced()->attachments()->store($company, "a1", strval($i));
                }

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $index = new Companies_SortByName();
            $index->execute($store);

            $stats = $store->maintenance()->send(new GetEssentialStatisticsOperation());
            $this->assertEquals(20, $stats->getCountOfAttachments());
            $this->assertEquals(0, $stats->getCountOfConflicts());
            $this->assertEquals(20, $stats->getCountOfCounterEntries());
            $this->assertEquals(21, $stats->getCountOfDocuments());
            $this->assertEquals(0, $stats->getCountOfDocumentsConflicts());
            $this->assertEquals(1, $stats->getCountOfIndexes());
            $this->assertEquals(0, $stats->getCountOfRevisionDocuments());
            $this->assertEquals(20, $stats->getCountOfTimeSeriesSegments());
            $this->assertEquals(0, $stats->getCountOfTombstones());
            $this->assertCount(1, $stats->getIndexes());

            $indexInformation = $stats->getIndexes()[0];
            $this->assertEquals($index->getIndexName(), $indexInformation->getName());
        } finally {
            $store->close();
        }
    }

    public function testEssentialIndexInformationReadsArchivedDataProcessingBehavior(): void
    {
        /** @var EssentialIndexInformation $information */
        $information = JsonExtensions::getDefaultMapper()->deserialize(
            '{"Name":"Orders/ByCompany","LockMode":"Unlock","Priority":"Normal","Type":"Map","SourceType":"Documents","ArchivedDataProcessingBehavior":"IncludeArchived"}',
            EssentialIndexInformation::class,
            'json'
        );

        $this->assertEquals("Orders/ByCompany", $information->getName());
        $this->assertTrue($information->getArchivedDataProcessingBehavior()->isIncludeArchived());
    }
}
