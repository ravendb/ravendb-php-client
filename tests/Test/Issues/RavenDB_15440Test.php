<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Operations\Counters\CounterBatch;
use RavenDB\Documents\Operations\Counters\CounterBatchOperation;
use RavenDB\Documents\Operations\Counters\CounterOperation;
use RavenDB\Documents\Operations\Counters\CounterOperationType;
use RavenDB\Documents\Operations\Counters\DocumentCountersOperation;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_15440Test extends RemoteTestBase
{
    public function testCanGetCounterWhichDoesntExist(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Raven");
                $session->store($user, "users/1-A");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $longCounterName = str_repeat("a", 5);

            $documentCountersOperation = new DocumentCountersOperation();
            $documentCountersOperation->setDocumentId("users/1-A");
            $documentCountersOperation->setOperations([
                CounterOperation::create($longCounterName, CounterOperationType::increment(), 5)
            ]);

            $counterBatch = new CounterBatch();
            $counterBatch->setDocuments([$documentCountersOperation]);

            $store->operations()->send(new CounterBatchOperation($counterBatch));

            $session = $store->openSession();
            try {
                $dic = $session->countersFor("users/1-A")->get([$longCounterName, "no_such"]);

                $this->assertCount(1, $dic);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
