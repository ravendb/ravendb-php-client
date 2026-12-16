<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Operations\Counters\CounterBatch;
use RavenDB\Documents\Operations\Counters\CounterBatchOperation;
use RavenDB\Documents\Operations\Counters\CounterOperation;
use RavenDB\Documents\Operations\Counters\CounterOperationType;
use RavenDB\Documents\Operations\Counters\DocumentCountersOperation;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_22150Test extends RemoteTestBase
{
    public function testIncrementByDefaultValue(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Danielle");
                $session->store($user, "users/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $documentCounters = $session->countersFor("users/1");
                $documentCounters->increment("Likes", 10);
                $documentCounters->increment("Dislikes", 20);
                $documentCounters->increment("Downloads", 30);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $incrementWithoutDelta = new CounterOperation();
            $incrementWithoutDelta->setType(CounterOperationType::increment());
            $incrementWithoutDelta->setCounterName("dislikes");

            $documentCountersOperation = new DocumentCountersOperation();
            $documentCountersOperation->setDocumentId("users/1");
            $documentCountersOperation->setOperations([
                CounterOperation::create("likes", CounterOperationType::increment(), 5),
                $incrementWithoutDelta
            ]);

            $counterBatch = new CounterBatch();
            $counterBatch->setDocuments([$documentCountersOperation]);

            $operationResult = $store->operations()->send(new CounterBatchOperation($counterBatch));

            $this->assertEquals(21, $operationResult->getCounters()[1]->getTotalValue());
        } finally {
            $store->close();
        }
    }
}
