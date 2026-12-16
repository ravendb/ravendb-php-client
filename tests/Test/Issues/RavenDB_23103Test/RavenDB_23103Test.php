<?php

namespace tests\RavenDB\Test\Issues\RavenDB_23103Test;

use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\DeleteByQueryOperation;
use RavenDB\Documents\Operations\PatchByQueryOperation;
use RavenDB\Documents\Queries\IndexPatchOptions;
use RavenDB\Documents\Queries\IndexQuery;
use RavenDB\Documents\Queries\QueryOperationOptions;
use RavenDB\Exceptions\RavenTimeoutException;
use RavenDB\ServerWide\DatabaseRecord;
use RavenDB\Type\Duration;
use tests\RavenDB\RemoteTestBase;

class RavenDB_23103Test extends RemoteTestBase
{
    private const NUMBER_OF_COMPANIES = 1024;

    protected function customizeDbRecord(DatabaseRecord &$dbRecord): void
    {
        $settings = $dbRecord->getSettings();
        $settings["Indexing.MapBatchSize"] = "128";
        $dbRecord->setSettings($settings);
    }

    public function testPatchByQueryWaitsForTheStaticIndex(): void
    {
        $store = $this->getStoreWithCompanies();
        try {
            $patchOptions = new IndexPatchOptions(Duration::ofSeconds(30));
            $patchOptions->setThrowOnTimeoutInWaitForIndexes(true);

            $this->patchNames($store, $patchOptions);

            $session = $store->openSession();
            try {
                $count = $session->query(Company::class, Companies_ByName::class)
                    ->whereEquals("name", "Name2")
                    ->count();

                $this->assertEquals(self::NUMBER_OF_COMPANIES, $count);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testPatchByQueryThrowsWhenTheIndexWaitTimesOut(): void
    {
        $store = $this->getStoreWithCompanies();
        try {
            $patchOptions = new IndexPatchOptions(Duration::ofMillis(1));
            $patchOptions->setThrowOnTimeoutInWaitForIndexes(true);

            $this->expectException(RavenTimeoutException::class);
            $this->patchNames($store, $patchOptions);
        } finally {
            $store->close();
        }
    }

    public function testPatchByQueryThrowsWhenTheWaitForSpecificIndexesTimesOut(): void
    {
        $store = $this->getStoreWithCompanies();
        try {
            $patchOptions = new IndexPatchOptions(Duration::ofMillis(1));
            $patchOptions->setThrowOnTimeoutInWaitForIndexes(true);
            $patchOptions->setWaitForSpecificIndexes([(new Companies_ByName())->getIndexName()]);

            $this->expectException(RavenTimeoutException::class);
            $this->patchNames($store, $patchOptions);
        } finally {
            $store->close();
        }
    }

    #[DoesNotPerformAssertions]
    public function testPatchByQueryCompletesWhenTheTimeoutShouldNotThrow(): void
    {
        $store = $this->getStoreWithCompanies();
        try {
            $this->patchNames($store, new IndexPatchOptions(Duration::ofMillis(1)));
        } finally {
            $store->close();
        }
    }

    public function testDeleteByQueryWaitsForTheStaticIndex(): void
    {
        $store = $this->getStoreWithCompanies();
        try {
            $this->deleteCompanies($store, new IndexPatchOptions(Duration::ofSeconds(30)));

            $session = $store->openSession();
            try {
                $this->assertEquals(0, $session->query(Company::class, Companies_ByName::class)->count());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testDeleteByQueryThrowsWhenTheIndexWaitTimesOut(): void
    {
        $store = $this->getStoreWithCompanies();
        try {
            $patchOptions = new IndexPatchOptions(Duration::ofMillis(1));
            $patchOptions->setThrowOnTimeoutInWaitForIndexes(true);

            $this->expectException(RavenTimeoutException::class);
            $this->deleteCompanies($store, $patchOptions);
        } finally {
            $store->close();
        }
    }

    private function getStoreWithCompanies(): DocumentStoreInterface
    {
        $store = $this->getDocumentStore();
        (new Companies_ByName())->execute($store);

        $session = $store->openSession();
        try {
            for ($i = 0; $i < self::NUMBER_OF_COMPANIES; $i++) {
                $company = new Company();
                $company->setName("Name1");
                $session->store($company, "Companies/" . $i);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }

        $this->waitForIndexing($store);

        return $store;
    }

    private function patchNames(DocumentStoreInterface $store, IndexPatchOptions $patchOptions): void
    {
        $query = new IndexQuery("from index '" . (new Companies_ByName())->getIndexName() . "' as c update { c.name = 'Name2' }");

        $store->operations()->sendAsync(new PatchByQueryOperation($query, $this->options($patchOptions)))->waitForCompletion();
    }

    private function deleteCompanies(DocumentStoreInterface $store, IndexPatchOptions $patchOptions): void
    {
        $query = new IndexQuery("from index '" . (new Companies_ByName())->getIndexName() . "'");

        $store->operations()->sendAsync(new DeleteByQueryOperation($query, $this->options($patchOptions)))->waitForCompletion();
    }

    private function options(IndexPatchOptions $patchOptions): QueryOperationOptions
    {
        $options = new QueryOperationOptions();
        $options->setIndexPatchOptions($patchOptions);
        return $options;
    }
}
