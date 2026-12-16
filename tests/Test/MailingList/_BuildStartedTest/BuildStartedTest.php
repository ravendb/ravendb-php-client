<?php

namespace tests\RavenDB\Test\MailingList\_BuildStartedTest;

use tests\RavenDB\RemoteTestBase;

class BuildStartedTest extends RemoteTestBase
{
    public function testDocumentStoreFailsWhenGrabbingNonExistingItemAndStoringNewOne(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $testModelItem = $session->query(TestModel::class)
                    ->whereEquals("id", "1")
                    ->singleOrDefault();

                if ($testModelItem === null) {
                    $testModelItem = new TestModel();
                    $testModelItem->setId("1");
                }

                $this->assertNotNull($testModelItem);
                $session->store($testModelItem);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $list = $session->query(TestModel::class)
                    ->waitForNonStaleResults()
                    ->toList();

                $this->assertCount(1, $list);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
