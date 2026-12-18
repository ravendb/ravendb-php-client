<?php

namespace tests\RavenDB\Test\Client\Changes\_DatabaseChangesTest;

use RavenDB\Documents\Changes\OnReconnect;
use RavenDB\Documents\Operations\BulkOperationResult;
use RavenDB\Documents\Operations\DeleteByQueryOperation;
use RavenDB\Documents\Operations\OperationStatus;
use RavenDB\Documents\Operations\OperationStatusChange;
use RavenDB\Documents\Operations\PatchByQueryOperation;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Exceptions\Database\DatabaseDoesNotExistException;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Primitives\EventArgs;
use RavenDB\ServerWide\DatabaseRecord;
use RavenDB\ServerWide\Operations\CreateDatabaseOperation;
use RavenDB\ServerWide\Operations\DeleteDatabasesOperation;
use RavenDB\Type\Duration;
use RavenDB\Documents\Changes\DocumentChange;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class DatabaseChangesTest extends RemoteTestBase
{
    public function testDatabaseChangesWhenRetryAfterCreatingDatabaseShouldSubscribe(): void
    {
        $store = $this->getDocumentStore();
        try {
            $database = $store->getDatabase() . "_created_later";

            $changes = $store->changes($database);
            $observable = $changes->forDocumentsInCollection(User::class);
            try {
                $observable->ensureSubscribedNow();
                $this->fail("Expected DatabaseDoesNotExistException");
            } catch (DatabaseDoesNotExistException) {
                $this->assertFalse($changes->isConnected());
            }
            $changes->close();

            $store->maintenance()->server()->send(new CreateDatabaseOperation(new DatabaseRecord($database)));
            try {
                $changes = $store->changes($database);
                $observable = $changes->forDocumentsInCollection(User::class);
                $observable->ensureSubscribedNow();

                $this->assertTrue($changes->isConnected());
                $changes->close();
            } finally {
                $store->maintenance()->server()->send(new DeleteDatabasesOperation($database, true));
            }
        } finally {
            $store->close();
        }
    }

    public function testDatabaseChangesWhenTryToReconnectAfterDeletingDatabaseShouldFailToSubscribe(): void
    {
        $store = $this->getDocumentStore();
        try {
            $database = $store->getDatabase() . "_deleted";
            $store->maintenance()->server()->send(new CreateDatabaseOperation(new DatabaseRecord($database)));

            $statuses = [];
            $changes = $store->changes($database);
            $changes->addConnectionStatusChangedListener(function ($sender, EventArgs $args) use (&$statuses) {
                $statuses[] = $args;
            });
            $observable = $changes->forDocumentsInCollection(User::class);
            $observable->ensureSubscribedNow();
            $this->assertInstanceOf(OnReconnect::class, $statuses[0]);

            $store->maintenance()->server()->send(new DeleteDatabasesOperation($database, true));

            try {
                $changes->processChanges(Duration::ofSeconds(30));
                $this->fail("Expected DatabaseDoesNotExistException");
            } catch (DatabaseDoesNotExistException) {
                $this->assertFalse($changes->isConnected());
                $this->assertNotInstanceOf(OnReconnect::class, end($statuses));
            }
            $changes->close();

            $changes = $store->changes($database);
            $this->expectException(DatabaseDoesNotExistException::class);
            $changes->forDocumentsInCollection(User::class)->ensureSubscribedNow();
        } finally {
            $store->close();
        }
    }

    public function testDatabaseChangesWhenDisposeDatabaseChangesShouldSetConnectionStateDisposed(): void
    {
        $store = $this->getDocumentStore();
        try {
            $changes = $store->changes();
            $observable = $changes->forDocumentsInCollection(User::class);
            $observable->ensureSubscribedNow();

            $changes->close();

            $this->assertNotSame($changes, $store->changes());

            $this->expectException(IllegalStateException::class);
            $observable->ensureSubscribedNow();
        } finally {
            $store->close();
        }
    }

    public function testClosingFromCallbackStopsProcessingChanges(): void
    {
        $store = $this->getDocumentStore();
        try {
            $changes = $store->changes();
            $observable = $changes->forAllDocuments();
            $observable->subscribe(function () use ($changes) {
                $changes->close();
            });
            $observable->ensureSubscribedNow();

            $session = $store->openSession();
            try {
                $session->store(new User(), "users/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $start = hrtime(true);
            $this->assertFalse($changes->processChanges(Duration::ofSeconds(30)));
            $this->assertLessThan(15, (hrtime(true) - $start) / 1e9);
            $this->assertFalse($changes->isConnected());
        } finally {
            $store->close();
        }
    }

    public function testCanConnectToRequestedNode(): void
    {
        $store = $this->getDocumentStore();
        try {
            $requestExecutor = $store->getRequestExecutor();
            $requestExecutor->ensureFirstTopologyUpdate();
            $nodeTag = $requestExecutor->getTopologyNodes()[0]->getClusterTag();

            $changes = $store->changes(null, $nodeTag);
            $this->assertNotSame($changes, $store->changes());

            $ids = [];
            $observable = $changes->forDocument("users/1");
            $observable->subscribe(function (DocumentChange $change) use (&$ids) {
                $ids[] = $change->getId();
            });
            $observable->ensureSubscribedNow();

            $session = $store->openSession();
            try {
                $session->store(new User(), "users/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertTrue($changes->processChanges(Duration::ofSeconds(10), function () use (&$ids) {
                return count($ids) > 0;
            }));
            $this->assertEquals(["users/1"], $ids);
        } finally {
            $store->close();
        }
    }

    public function testCanGetOperationStatusChangesOfDeleteByQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store, 10);

            $changes = $store->changes(null, $this->firstNodeTag($store));

            $statuses = [];
            $observable = $changes->forAllOperations();
            $observable->subscribe(function (OperationStatusChange $change) use (&$statuses) {
                $statuses[$change->getOperationId()][] = $change;
            });
            $observable->ensureSubscribedNow();

            $operation = $store->operations()->sendAsync(new DeleteByQueryOperation("from Users"));
            $operationId = $operation->getId();

            $this->assertTrue($changes->processChanges(Duration::ofSeconds(15), function () use (&$statuses, $operationId) {
                return self::lastStatus($statuses[$operationId] ?? []) === OperationStatus::Completed;
            }));

            $state = end($statuses[$operationId])->getState();
            $this->assertInstanceOf(BulkOperationResult::class, $state->getResult());
            $this->assertEquals(10, $state->getResult()->getTotal());
        } finally {
            $store->close();
        }
    }

    public function testCanGetOperationStatusChangesForOperationIdOfPatchByQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store, 10);

            $changes = $store->changes(null, $this->firstNodeTag($store));

            // watch-operation needs the id, so all-operations keeps the notifications sent before it is confirmed
            $allOperations = $changes->forAllOperations();
            $allOperations->subscribe(function () {
            });
            $allOperations->ensureSubscribedNow();

            $operation = $store->operations()->sendAsync(new PatchByQueryOperation("from Users update { this.name = 'patched'; }"));

            $statuses = [];
            $observable = $changes->forOperationId($operation->getId());
            $observable->subscribe(function (OperationStatusChange $change) use (&$statuses) {
                $statuses[] = $change;
            });
            $observable->ensureSubscribedNow();

            $otherOperationStatuses = [];
            $otherObservable = $changes->forOperationId($operation->getId() + 1000);
            $otherObservable->subscribe(function (OperationStatusChange $change) use (&$otherOperationStatuses) {
                $otherOperationStatuses[] = $change;
            });
            $otherObservable->ensureSubscribedNow();

            $this->assertTrue($changes->processChanges(Duration::ofSeconds(15), function () use (&$statuses) {
                return self::lastStatus($statuses) === OperationStatus::Completed;
            }));

            foreach ($statuses as $status) {
                $this->assertEquals($operation->getId(), $status->getOperationId());
            }
            $this->assertEquals(10, end($statuses)->getState()->getResult()->getTotal());
            $this->assertEmpty($otherOperationStatuses);
        } finally {
            $store->close();
        }
    }

    public function testOperationChangesRequireNodeTag(): void
    {
        $store = $this->getDocumentStore();
        try {
            $changes = $store->changes();

            $this->expectException(IllegalArgumentException::class);
            $changes->forAllOperations();
        } finally {
            $store->close();
        }
    }

    private function storeUsers($store, int $count): void
    {
        $session = $store->openSession();
        try {
            for ($i = 0; $i < $count; $i++) {
                $session->store(new User());
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private function firstNodeTag($store): string
    {
        $requestExecutor = $store->getRequestExecutor();
        $requestExecutor->ensureFirstTopologyUpdate();
        return $requestExecutor->getTopologyNodes()[0]->getClusterTag();
    }

    /**
     * @param OperationStatusChange[] $statuses
     */
    private static function lastStatus(array $statuses): ?OperationStatus
    {
        return $statuses === [] ? null : end($statuses)->getState()?->getStatus();
    }
}
