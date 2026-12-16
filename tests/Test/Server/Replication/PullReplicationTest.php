<?php

namespace tests\RavenDB\Test\Server\Replication;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\GetOngoingTaskInfoOperation;
use RavenDB\Documents\Operations\OngoingTasks\GetPullReplicationHubTasksInfoOperation;
use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskPullReplicationAsSink;
use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskType;
use RavenDB\Documents\Operations\Replication\PullReplicationAsSink;
use RavenDB\Documents\Operations\Replication\PutPullReplicationAsHubOperation;
use RavenDB\Exceptions\RavenException;
use RavenDB\ServerWide\Operations\ModifyOngoingTaskResult;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\ReplicationTestBase;

class PullReplicationTest extends ReplicationTestBase
{
    private function sendOrSkipWithoutLicense(callable $action): mixed
    {
        try {
            return $action();
        } catch (RavenException $exception) {
            if (str_contains($exception->getMessage(), "does not allow")) {
                $this->markTestSkipped("Server license does not allow replication tasks.");
            }

            throw $exception;
        }
    }

    public function testCanDefinePullReplication(): void
    {
        $store = $this->getDocumentStore();
        try {
            $result = $this->sendOrSkipWithoutLicense(
                fn() => $store->maintenance()->send(new PutPullReplicationAsHubOperation("test"))
            );

            $this->assertGreaterThan(0, $result->getTaskId());
        } finally {
            $store->close();
        }
    }

    public function testPullReplicationShouldWork(): void
    {
        $sink = $this->getDocumentStore();
        try {
            $hub = $this->getDocumentStore();
            try {
                $name = "pull-replication" . $sink->getDatabase();
                $this->sendOrSkipWithoutLicense(fn() => $hub->maintenance()->send(new PutPullReplicationAsHubOperation($name)));

                $this->storeUser($hub, "foo/bar");

                $this->setupPullReplication($name, $sink, $hub);

                $this->assertNotNull($this->waitForDocumentToReplicate($sink, User::class, "foo/bar", 8_000));
            } finally {
                $hub->close();
            }
        } finally {
            $sink->close();
        }
    }

    public function testCollectPullReplicationOngoingTaskInfo(): void
    {
        $sink = $this->getDocumentStore();
        try {
            $hub = $this->getDocumentStore();
            try {
                $name = "pull-replication" . $sink->getDatabase();
                $hubTask = $this->sendOrSkipWithoutLicense(fn() => $hub->maintenance()->send(new PutPullReplicationAsHubOperation($name)));

                $this->storeUser($hub, "foo/bar");

                $pullTasks = $this->setupPullReplication($name, $sink, $hub);

                $this->assertNotNull($this->waitForDocumentToReplicate($sink, User::class, "foo/bar", 8_000));

                /** @var OngoingTaskPullReplicationAsSink $sinkResult */
                $sinkResult = $sink->maintenance()->send(
                    new GetOngoingTaskInfoOperation($pullTasks[0]->getTaskId(), OngoingTaskType::pullReplicationAsSink())
                );

                $this->assertEquals($hub->getDatabase(), $sinkResult->getDestinationDatabase());
                $this->assertEquals(
                    parse_url((string) $hub->getUrls()[0], PHP_URL_PORT),
                    parse_url($sinkResult->getDestinationUrl(), PHP_URL_PORT)
                );

                $hubResult = $hub->maintenance()->send(new GetPullReplicationHubTasksInfoOperation($hubTask->getTaskId()));

                $this->assertEquals($name, $hubResult->getDefinition()->getName());
                $this->assertEquals($sink->getDatabase(), $hubResult->getOngoingTasks()[0]->getDestinationDatabase());
            } finally {
                $hub->close();
            }
        } finally {
            $sink->close();
        }
    }

    public function testExternalReplicationShouldWork(): void
    {
        $source = $this->getDocumentStore();
        try {
            $destination = $this->getDocumentStore();
            try {
                $results = $this->sendOrSkipWithoutLicense(fn() => $this->setupReplication($source, $destination));

                $this->assertGreaterThan(0, $results[0]->getTaskId());

                $this->storeUser($source, "users/1");

                $this->assertNotNull($this->waitForDocumentToReplicate($destination, User::class, "users/1", 8_000));
            } finally {
                $destination->close();
            }
        } finally {
            $source->close();
        }
    }

    private function storeUser(DocumentStoreInterface $store, string $id): void
    {
        $session = $store->openSession();
        try {
            $session->store(new User(), $id);
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    /**
     * @return ModifyOngoingTaskResult[]
     */
    private function setupPullReplication(string $remoteName, DocumentStoreInterface $sink, DocumentStoreInterface ...$hubs): array
    {
        $result = [];

        foreach ($hubs as $hub) {
            $pullReplication = new PullReplicationAsSink($hub->getDatabase(), "ConnectionString-" . $hub->getDatabase(), $remoteName);
            $result[] = $this->addWatcherToReplicationTopology($sink, $pullReplication);
        }

        return $result;
    }
}
