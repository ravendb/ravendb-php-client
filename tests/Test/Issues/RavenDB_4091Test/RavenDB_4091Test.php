<?php

namespace tests\RavenDB\Test\Issues\RavenDB_4091Test;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\DeleteByQueryOperation;
use RavenDB\Documents\Operations\DeterminateProgress;
use RavenDB\Documents\Operations\Operation;
use RavenDB\Documents\Operations\OperationProgressInterface;
use RavenDB\Documents\Operations\OperationStatusFetchMode;
use RavenDB\Documents\Operations\PatchByQueryOperation;
use RavenDB\Documents\Queries\IndexQuery;
use RavenDB\Documents\Queries\QueryOperationOptions;
use RavenDB\Type\Duration;
use tests\RavenDB\Infrastructure\Entity\Company;
use tests\RavenDB\RemoteTestBase;

class RavenDB_4091Test extends RemoteTestBase
{
    public function testCanGetInProgressOperationWhenDeletingByIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new Company_ByName())->execute($store);
            $this->put1500Companies($store);

            $this->waitForIndexing($store);

            $options = new QueryOperationOptions();
            $options->setMaxOpsPerSecond(500);

            $operation = $store->operations()->sendAsync(
                new DeleteByQueryOperation(new IndexQuery("FROM INDEX '" . (new Company_ByName())->getIndexName() . "'"), $options)
            );

            $this->assertProgressReported($operation, Duration::ofSeconds(300));
        } finally {
            $store->close();
        }
    }

    public function testCanGetInProgressOperationWhenPatchingByScript(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new Company_ByName())->execute($store);
            $this->put1500Companies($store);

            $this->waitForIndexing($store);

            $options = new QueryOperationOptions();
            $options->setMaxOpsPerSecond(500);

            $operation = $store->operations()->sendAsync(
                new PatchByQueryOperation(
                    new IndexQuery("FROM INDEX '" . (new Company_ByName())->getIndexName() . "' UPDATE {this.Sample = 'Value'}"),
                    $options
                )
            );

            $this->assertEquals(OperationStatusFetchMode::Polling, $operation->getStatusFetchMode());

            $this->assertProgressReported($operation, Duration::ofSeconds(60));
        } finally {
            $store->close();
        }
    }

    private function assertProgressReported(Operation $operation, Duration $timeout): void
    {
        $progresses = [];
        $operation->addOnProgressChangedListener(function ($sender, OperationProgressInterface $progress) use (&$progresses) {
            $progresses[] = $progress;
        });

        $operation->waitForCompletion($timeout);

        $this->assertNotEmpty($progresses);

        $processed = 0;
        foreach ($progresses as $progress) {
            $this->assertInstanceOf(DeterminateProgress::class, $progress);
            $this->assertGreaterThanOrEqual($processed, $progress->getProcessed());
            $processed = $progress->getProcessed();
        }

        $result = end($progresses)->toJson();
        $this->assertLessThanOrEqual(1500, $result['Processed']);
        $this->assertEquals(1500, $result['Total']);
    }

    private function put1500Companies(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            for ($i = 0; $i < 1500; $i++) {
                $company = new Company();
                $company->setName('Company ' . $i);
                $session->store($company);
            }

            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
