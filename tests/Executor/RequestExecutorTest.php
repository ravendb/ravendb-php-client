<?php

namespace tests\RavenDB\Executor;

use Composer\Platform\Runtime;
use Exception;
use RavenDB\Documents\Commands\GetNextOperationIdCommand;
use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\DatabaseHealthCheckCommand;
use RavenDB\Documents\Session\BeforeRequestEventArgs;
use RavenDB\Exceptions\Database\DatabaseDoesNotExistException;
use RavenDB\Http\NodeSelector;
use RavenDB\Http\RequestExecutor;
use RavenDB\Http\ServerNode;
use RavenDB\Http\ServerNodeRole;
use RavenDB\Http\Topology;
use RavenDB\Http\UpdateTopologyParameters;
use RavenDB\ServerWide\Operations\GetDatabaseNamesOperation;
use RuntimeException;
use tests\RavenDB\RemoteTestBase;
use Throwable;
use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;

class RequestExecutorTest extends RemoteTestBase
{
//    public function failuresDoesNotBlockConnectionPool(): void {
//        DocumentConventions conventions = new DocumentConventions();
//
//        try (DocumentStore store = getDocumentStore()) {
//            try (RequestExecutor executor = RequestExecutor.create(store.getUrls(), "no_such_db", null, null,null, store.getExecutorService(), conventions)) {
//                int errorsCount = 0;
//
//                for (int i = 0; i < 40; i++) {
//                    try {
//                        GetNextOperationIdCommand command = new GetNextOperationIdCommand();
//                        executor.execute(command);
//                    } catch (Exception e) {
//                        errorsCount++;
//                    }
//                }
//
//                assertThat(errorsCount).isEqualTo(40);
//
//                assertThatThrownBy(() -> {
//                    GetDatabaseNamesOperation databaseNamesOperation = new GetDatabaseNamesOperation(0, 20);
//                    RavenCommand<String[]> command = databaseNamesOperation.getCommand(conventions);
//                    executor.execute(command);
//                }).isExactlyInstanceOf(DatabaseDoesNotExistException.class);
//            }
//        }
//    }

    #[DoesNotPerformAssertions]
    public function testCanIssueManyRequests(): void
    {
        $conventions = new DocumentConventions();

        $store = $this->getDocumentStore();
        try {
            $executor = RequestExecutor::create($store->getUrls(), $store->getDatabase(), null, $conventions);
            try {
                for ($i = 0; $i < 50; $i++) {
                    $databaseNamesOperation = new GetDatabaseNamesOperation(0, 20);
                    $command = $databaseNamesOperation->getCommand($conventions);
                    $executor->execute($command);
                }
            } finally {
                $executor->close();
            }
        } finally {
            $store->close();
        }
    }

//    public function canFetchDatabasesNames(): void {
//        DocumentConventions conventions = new DocumentConventions();
//
//        try (DocumentStore store = getDocumentStore()) {
//            try (RequestExecutor executor = RequestExecutor.create(store.getUrls(), store.getDatabase(), null, null, null, store.getExecutorService(), conventions)) {
//                GetDatabaseNamesOperation databaseNamesOperation = new GetDatabaseNamesOperation(0, 20);
//                RavenCommand<String[]> command = databaseNamesOperation.getCommand(conventions);
//                executor.execute(command);
//
//                String[] dbNames = command.getResult();
//
//                assertThat(dbNames).contains(store.getDatabase());
//            }
//        }
//    }

    public function testThrowsWhenUpdatingTopologyOfNotExistingDb(): void
    {
        $conventions = new DocumentConventions();

        $store = $this->getDocumentStore();
        try {
            $executor = RequestExecutor::create($store->getUrls(), "no_such_db", null, $conventions);
            try {
                $serverNode = new ServerNode();
                $serverNode->setUrl($store->getUrls()[0]);
                $serverNode->setDatabase("no_such");

                $updateTopologyParameters = new UpdateTopologyParameters($serverNode);
                $updateTopologyParameters->setTimeoutInMs(5000);

                try {
                    $executor->updateTopologyAsync($updateTopologyParameters);

                    throw new Exception('It should throw exception before reaching this code');
                } catch (Throwable $exception) {
                    $this->assertInstanceOf(DatabaseDoesNotExistException::class, $exception);
                }
            } finally {
                $executor->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testThrowsWhenDatabaseDoesNotExist(): void
    {
        $conventions = new DocumentConventions();

        $store = $this->getDocumentStore();
        try {
            $executor = RequestExecutor::create($store->getUrls(), "no_such_db", null, $conventions);
            try {
                $command = new GetNextOperationIdCommand();

                $this->expectException(DatabaseDoesNotExistException::class);
                $executor->execute($command);
            } finally {
                $executor->close();
            }
        } finally {
            $store->close();
        }
    }


    public function testCanCreateSingleNodeRequestExecutor(): void
    {
        $documentConventions = new DocumentConventions();
        $store = $this->getDocumentStore();
        try {
            $executor = RequestExecutor::createForSingleNodeWithoutConfigurationUpdates($store->getUrls()[0], $store->getDatabase(), null, $documentConventions);
            try {
                $nodes = $executor->getTopologyNodes();

                $this->assertCount(1, $nodes);

                $serverNode = $nodes[0];
                $this->assertEquals($store->getUrls()[0], $serverNode->getUrl());
                $this->assertEquals($store->getDatabase(), $serverNode->getDatabase());

                $command = new GetNextOperationIdCommand();

                $executor->execute($command);

                $this->assertNotNull($command->getResult());
            } finally {
                $executor->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanChooseOnlineNode(): void
    {
        $documentConventions = new DocumentConventions();

        $store = $this->getDocumentStore();
        try {
            $url = $store->getUrls()[0];
            $dbName = $store->getDatabase();

            $executor = RequestExecutor::create(
                ["http://no-such-host:8080", "http://another-offline:8080", $url],
                $dbName,
                null,
                $documentConventions
            );
            try {
                $command = new GetNextOperationIdCommand();
                $executor->execute($command);

                $this->assertNotNull($command->getResult());

                $topologyNodes = $executor->getTopologyNodes();

                $this->assertCount(1, $topologyNodes);

                $this->assertEquals($url->getValue(), $topologyNodes[0]->getUrl()->getValue());

                $this->assertEquals($url->getValue(), $executor->getUrl());
            } finally {
                $executor->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testFailsWhenServerIsOffline(): void
    {
        $documentConventions = new DocumentConventions();

        $store = $this->getDocumentStore();
        try {
            $executor = RequestExecutor::create(["http://no-such-host:8081"], "db1", null, $documentConventions);
            try {
                try {
                    $command = new GetNextOperationIdCommand();

                    // don't even start server
                    $executor->execute($command);
                } finally {
                    $executor->close();
                }
            } catch (\Throwable $exception) {
                $cause = $exception->getPrevious();

                $this->assertNotNull($cause);
                $this->assertInstanceOf(Exception::class, $cause);
                $this->assertStringStartsWith('Could not resolve host: no-such-host for "http://no-such-host:8081/databases/db1/operations/next-operation-id"', $cause->getMessage());
            }
        } finally {
            $store->close();
        }
    }

    public function testRefreshesTopologyOnlyAfterTheInterval(): void
    {
        $conventions = new DocumentConventions();

        $store = $this->getDocumentStore();
        try {
            $executor = RequestExecutor::create($store->getUrls(), $store->getDatabase(), null, $conventions);
            try {
                $now = 0;
                $executor->setClock(function () use (&$now) {
                    return $now;
                });

                $topologyRequests = 0;
                $executor->addOnBeforeRequestListener(function ($sender, BeforeRequestEventArgs $event) use (&$topologyRequests) {
                    if (str_contains($event->getUrl(), '/topology?')) {
                        $topologyRequests++;
                    }
                });

                $now = 299_999;
                $executor->execute(new GetNextOperationIdCommand());
                $this->assertEquals(0, $topologyRequests);

                $now = 300_000;
                $executor->execute(new GetNextOperationIdCommand());
                $this->assertEquals(1, $topologyRequests);

                $executor->execute(new GetNextOperationIdCommand());
                $this->assertEquals(1, $topologyRequests);

                $healthCheck = new DatabaseHealthCheckCommand();
                $executor->execute($healthCheck);
                $this->assertLessThan(300, $healthCheck->getStatusCode());
            } finally {
                $executor->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testSpeedTestPicksFastestNodeAndRestartsAfterAMinute(): void
    {
        $now = 0;
        $selector = new NodeSelector(
            self::topologyOf(self::memberNode('http://a:8080', 'db', 'A'), self::memberNode('http://b:8080', 'db', 'B'), self::memberNode('http://c:8080', 'db', 'C')),
            function () use (&$now) {
                return $now;
            }
        );
        $nodes = $selector->getTopology()->getNodes();

        $selector->scheduleSpeedTest();
        $this->assertTrue($selector->inSpeedTestPhase());

        $selector->recordFastest(1, $nodes[1]);
        for ($i = 0; $i < 10; $i++) {
            $selector->recordFastest(2, $nodes[2]);
        }

        $this->assertFalse($selector->inSpeedTestPhase());
        $this->assertEquals(2, $selector->getFastestNode()->currentIndex);

        $now = 59_999;
        $selector->runDueTimers();
        $this->assertFalse($selector->inSpeedTestPhase());

        $now = 60_000;
        $selector->runDueTimers();
        $this->assertTrue($selector->inSpeedTestPhase());
        $this->assertEquals(2, $selector->getFastestNode()->currentIndex);
    }

    public function testRoundRobinRotatesBySessionIdAndSkipsFailedNodes(): void
    {
        $selector = new NodeSelector(self::topologyOf(
            self::memberNode('http://a:8080', 'db', 'A'),
            self::memberNode('http://b:8080', 'db', 'B'),
            self::memberNode('http://c:8080', 'db', 'C')
        ));

        $this->assertEquals(
            [0, 1, 2, 0, 1],
            array_map(fn($sessionId) => $selector->getNodeBySessionId($sessionId)->currentIndex, [0, 1, 2, 3, 4])
        );

        $selector->onFailedRequest(1);
        $this->assertEquals(2, $selector->getNodeBySessionId(1)->currentIndex);

        $selector->onFailedRequest(2);
        $this->assertEquals(0, $selector->getNodeBySessionId(2)->currentIndex);
    }

    public function testSessionContextGivesStableSessionIdPerContext(): void
    {
        $store = $this->getDocumentStore();
        try {
            $first = $store->openSession();
            $second = $store->openSession();
            $first->advanced()->getSessionInfo()->setContext('alice');
            $second->advanced()->getSessionInfo()->setContext('alice');

            $sessionId = $first->advanced()->getSessionInfo()->getSessionId();
            $this->assertSame($sessionId, $first->advanced()->getSessionInfo()->getSessionId());
            $this->assertSame($sessionId, $second->advanced()->getSessionInfo()->getSessionId());

            $withoutContext = $store->openSession()->advanced()->getSessionInfo()->getSessionId();
            $this->assertNotSame($withoutContext, $store->openSession()->advanced()->getSessionInfo()->getSessionId());
        } finally {
            $store->close();
        }
    }

    private static function memberNode(string $url, string $database, string $tag): ServerNode
    {
        $node = new ServerNode();
        $node->setUrl($url);
        $node->setDatabase($database);
        $node->setClusterTag($tag);
        $node->setServerRole(ServerNodeRole::member());
        return $node;
    }

    private static function topologyOf(ServerNode ...$nodes): Topology
    {
        $topology = new Topology();
        $topology->setEtag(1);
        $topology->setNodes($nodes);
        return $topology;
    }
}
