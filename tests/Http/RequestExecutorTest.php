<?php

namespace tests\RavenDB\Http;

use Closure;
use RavenDB\Documents\Commands\GetNextOperationIdCommand;
use RavenDB\Documents\Commands\NextIdentityForCommand;
use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\DocumentStore;
use RavenDB\Documents\Session\BeforeRequestEventArgs;
use RavenDB\Documents\Session\FailedRequestEventArgs;
use RavenDB\Documents\Session\SucceedRequestEventArgs;
use RavenDB\Exceptions\AllTopologyNodesDownException;
use RavenDB\Http\ClusterRequestExecutor;
use RavenDB\Http\GetDatabaseNamesResponse;
use RavenDB\Http\HttpClientInterface;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\HttpResponse;
use RavenDB\Http\HttpResponseInterface;
use RavenDB\Http\NodeSelector;
use RavenDB\Http\ReadBalanceBehavior;
use RavenDB\Http\RequestExecutor;
use RavenDB\Http\ServerNode;
use RavenDB\Http\ServerNodeRole;
use RavenDB\Http\StreamedHttpResponse;
use RavenDB\Http\Topology;
use RavenDB\ServerWide\Operations\GetDatabaseNamesOperation;
use RuntimeException;
use tests\RavenDB\RemoteTestBase;
use RavenDB\Documents\Session\TopologyUpdatedEventArgs;
use RavenDB\Http\UpdateTopologyParameters;

class RequestExecutorTest extends RemoteTestBase
{
    public function testCanFetchDatabasesNames()
    {
        $conventions = new DocumentConventions();

        /** @var DocumentStore $store */
        $store = $this->getDocumentStore();

        try {
//            executor = RequestExecutor.create(
//                  store.getUrls(),
//                  store.getDatabase(),
//                  null,
//                  null,
//                  null,
//                  store.getExecutorService(),
//                  conventions
//            );
            $executor = RequestExecutor::create($store->getUrls(), $store->getDatabase(), $store->getAuthOptions(), $conventions);

            $succeededUrls = [];
            $executor->addOnSucceedRequestListener(function ($sender, SucceedRequestEventArgs $event) use (&$succeededUrls) {
                $succeededUrls[] = $event->getUrl();
            });

            $databaseNamesOperation = new GetDatabaseNamesOperation(0, 20);

            $command = $databaseNamesOperation->getCommand($conventions);
            $executor->execute($command);

            /** @var GetDatabaseNamesResponse $dbNames */
            $dbNames = $command->getResult();

            $this->assertContains($store->getDatabase(), $dbNames->toArray());

            $this->assertNotEmpty($succeededUrls);

            $this->assertNotEmpty($executor->getLastServerVersion());
        } finally {
            $store->close();
        }
    }

    public function testClusterExecutorTracksTopologyEtag(): void
    {
        $store = $this->getDocumentStore();
        try {
            $conventions = new DocumentConventions();
            $executor = ClusterRequestExecutor::create($store->getUrls(), null, $store->getAuthOptions(), $conventions);

            $command = (new GetDatabaseNamesOperation(0, 20))->getCommand($conventions);
            $executor->execute($command);

            $this->assertGreaterThan(0, $executor->getTopologyEtag());

            $headers = null;
            $executor->addOnBeforeRequestListener(function ($sender, BeforeRequestEventArgs $event) use (&$headers) {
                $headers = $event->getRequest()->getOptions()['headers'];
            });
            $executor->execute((new GetDatabaseNamesOperation(0, 20))->getCommand($conventions));

            $this->assertEquals($executor->getTopologyEtag(), $headers['Cluster-Topology-Etag']);
            $this->assertArrayNotHasKey('Topology-Etag', $headers);
        } finally {
            $store->close();
        }
    }

    public function testFailsOverToNextNodeAndRaisesFailedRequest(): void
    {
        $connectionError = new RuntimeException('connection refused');
        $requests = [];
        $executor = self::executorWithFakeTransport(['A', 'B'], function (HttpRequestInterface $request) use ($connectionError) {
            if (self::isNode($request, 'A')) {
                throw $connectionError;
            }
            return self::response(200, '{"Id": 7, "NodeTag": "B"}');
        }, $requests);

        $failedRequests = [];
        $executor->addOnFailedRequestListener(function ($sender, FailedRequestEventArgs $args) use (&$failedRequests) {
            $failedRequests[] = $args;
        });

        $command = new GetNextOperationIdCommand();
        $executor->execute($command);

        $this->assertEquals(7, $command->getResult());
        $this->assertEquals(['A', 'B'], self::nodeTags($requests));

        $this->assertCount(1, $failedRequests);
        $this->assertEquals('db1', $failedRequests[0]->getDatabase());
        $this->assertStringStartsWith('http://node-a/', $failedRequests[0]->getUrl());
        $this->assertSame($connectionError, $failedRequests[0]->getException());
        $this->assertSame($requests[0], $failedRequests[0]->getRequest());
        $this->assertNull($failedRequests[0]->getResponse());
    }

    public function testFailsOverToNextNodeWhenServerIsUnavailable(): void
    {
        $requests = [];
        $executor = self::executorWithFakeTransport(['A', 'B'], function (HttpRequestInterface $request) {
            return self::isNode($request, 'A')
                ? self::response(503, '')
                : self::response(200, '{"Id": 7, "NodeTag": "B"}');
        }, $requests);

        $failedResponses = [];
        $executor->addOnFailedRequestListener(function ($sender, FailedRequestEventArgs $args) use (&$failedResponses) {
            $failedResponses[] = $args->getResponse()->getStatusCode();
        });

        $command = new GetNextOperationIdCommand();
        $executor->execute($command);

        $this->assertEquals(7, $command->getResult());
        $this->assertEquals(['A', 'B'], self::nodeTags($requests));
        $this->assertEquals([503], $failedResponses);
        $this->assertEquals('B', $executor->getPreferredNode()->currentNode->getClusterTag());
    }

    public function testRetriesOnNextNodeWhenTooEarly(): void
    {
        $requests = [];
        $executor = self::executorWithFakeTransport(['A', 'B'], function (HttpRequestInterface $request) {
            return self::isNode($request, 'A')
                ? self::response(425, '')
                : self::response(200, '{"Id": 7, "NodeTag": "B"}');
        }, $requests);

        $command = new GetNextOperationIdCommand();
        $executor->execute($command);

        $this->assertEquals(7, $command->getResult());
        $this->assertEquals(['A', 'B'], self::nodeTags($requests));
        $this->assertEquals('A', $executor->getPreferredNode()->currentNode->getClusterTag());
    }

    public function testRefreshesTopologyAndRetriesWhenAllNodesAreGone(): void
    {
        $requests = [];
        $executor = self::executorWithFakeTransport(['A', 'B'], function (HttpRequestInterface $request) {
            if (str_contains($request->getUrl(), '/topology?')) {
                return self::response(200, '{"Etag": 2, "Nodes": [{"Url": "http://node-c", "ClusterTag": "C", "Database": "db1", "ServerRole": "Member"}]}');
            }
            return self::isNode($request, 'C')
                ? self::response(200, '{"Id": 7, "NodeTag": "C"}')
                : self::response(410, '');
        }, $requests);

        $command = new GetNextOperationIdCommand();
        $executor->execute($command);

        $this->assertEquals(7, $command->getResult());
        $this->assertEquals(['A', 'B', 'B', 'C'], self::nodeTags($requests));
        $this->assertStringContainsString('/topology?', $requests[2]->getUrl());
        $this->assertEquals(2, $executor->getTopologyEtag());
    }

    public function testBroadcastReturnsFirstSuccessfulNodeResult(): void
    {
        $requests = [];
        $executor = self::executorWithFakeTransport(['A', 'B', 'C'], function (HttpRequestInterface $request) {
            return self::isNode($request, 'C')
                ? self::response(200, '{"NewIdentityValue": 5}')
                : self::response(503, '');
        }, $requests);

        $command = new NextIdentityForCommand('users');
        $executor->execute($command);

        $this->assertEquals(5, $command->getResult());
        $this->assertEquals(['A', 'B', 'C'], self::nodeTags($requests));
    }

    public function testBroadcastThrowsWhenAllNodesFail(): void
    {
        $requests = [];
        $executor = self::executorWithFakeTransport(['A', 'B', 'C'], fn () => self::response(503, ''), $requests);

        try {
            $executor->execute(new NextIdentityForCommand('users'));
            $this->fail('Expected AllTopologyNodesDownException');
        } catch (AllTopologyNodesDownException $e) {
            $this->assertStringStartsWith('Broadcasting ' . NextIdentityForCommand::class . ' failed', $e->getMessage());
        }

        $this->assertEquals(['A', 'B', 'C', 'A'], self::nodeTags($requests));
    }

    public function testRechecksFailedNodeWithBackoffAndRestoresIt(): void
    {
        $nodeAIsUp = false;
        $requests = [];
        $executor = self::executorWithFakeTransport(['A', 'B'], function (HttpRequestInterface $request) use (&$nodeAIsUp) {
            if (self::isNode($request, 'A') && !$nodeAIsUp) {
                throw new RuntimeException('connection refused');
            }
            return str_ends_with($request->getUrl(), '/healthcheck')
                ? self::response(200, '')
                : self::response(200, '{"Id": 7, "NodeTag": "B"}');
        }, $requests);

        $now = 0;
        $executor->setClock(function () use (&$now) {
            return $now;
        });
        $healthChecks = function () use (&$requests) {
            return count(array_filter($requests, fn (HttpRequestInterface $request) => str_ends_with($request->getUrl(), '/healthcheck')));
        };

        $executor->execute(new GetNextOperationIdCommand());
        $this->assertFalse($executor->getNodeSelector()->nodeIsAvailable(0));

        $now = 99;
        $executor->execute(new GetNextOperationIdCommand());
        $this->assertEquals(0, $healthChecks());

        $now = 100;
        $executor->execute(new GetNextOperationIdCommand());
        $this->assertEquals(1, $healthChecks());
        $this->assertFalse($executor->getNodeSelector()->nodeIsAvailable(0));

        $now = 299;
        $executor->execute(new GetNextOperationIdCommand());
        $this->assertEquals(1, $healthChecks());

        $nodeAIsUp = true;
        $now = 300;
        $executor->execute(new GetNextOperationIdCommand());
        $this->assertEquals(2, $healthChecks());
        $this->assertTrue($executor->getNodeSelector()->nodeIsAvailable(0));
        $this->assertEquals('A', self::nodeTags($requests)[count($requests) - 1]);
    }

    public function testFastestNodeSpeedTestPicksTheFastestNode(): void
    {
        $conventions = new DocumentConventions();
        $conventions->setReadBalanceBehavior(ReadBalanceBehavior::fastestNode());

        $now = 0;
        $requests = [];
        $executor = self::executorWithFakeTransport(['A', 'B'], function (HttpRequestInterface $request) use (&$now) {
            $now += self::isNode($request, 'A') ? 10 : 3;
            return self::response(200, '{"Databases": ["db1"]}');
        }, $requests, $conventions);
        $executor->setClock(function () use (&$now) {
            return $now;
        });

        $executor->getNodeSelector()->scheduleSpeedTest();
        for ($i = 0; $i < 10; $i++) {
            $executor->execute((new GetDatabaseNamesOperation(0, 20))->getCommand($conventions));
        }

        $this->assertFalse($executor->inSpeedTestPhase());
        $this->assertEquals('B', $executor->getFastestNode()->currentNode->getClusterTag());
        $this->assertCount(20, $requests);

        $executor->execute((new GetDatabaseNamesOperation(0, 20))->getCommand($conventions));
        $this->assertEquals('B', self::nodeTags($requests)[20]);
        $this->assertCount(21, $requests);
    }

    private static function executorWithFakeTransport(array $tags, Closure $transport, array &$requests, ?DocumentConventions $conventions = null): RequestExecutor
    {
        $topology = new Topology();
        $topology->setEtag(1);
        $topology->setNodes(array_map(function (string $tag) {
            $node = new ServerNode();
            $node->setUrl('http://node-' . strtolower($tag));
            $node->setClusterTag($tag);
            $node->setDatabase('db1');
            $node->setServerRole(ServerNodeRole::member());
            return $node;
        }, $tags));

        $httpClient = new class($transport, $requests) implements HttpClientInterface {
            private Closure $transport;
            private array $requests;

            public function __construct(Closure $transport, array &$requests)
            {
                $this->transport = $transport;
                $this->requests = &$requests;
            }

            public function execute(HttpRequestInterface $request): HttpResponseInterface
            {
                $this->requests[] = $request;
                return ($this->transport)($request);
            }

            public function stream(HttpRequestInterface $request): StreamedHttpResponse
            {
                throw new RuntimeException('Streaming is not supported by this fake client');
            }
        };

        return new class($topology, $httpClient, $conventions ?? new DocumentConventions()) extends RequestExecutor {
            private HttpClientInterface $fakeHttpClient;

            public function __construct(Topology $topology, HttpClientInterface $httpClient, DocumentConventions $conventions)
            {
                parent::__construct('db1', null, $conventions);
                $this->fakeHttpClient = $httpClient;
                $this->setNodeSelector(new NodeSelector($topology, $this->timerClock()));
                $this->topologyEtag = $topology->getEtag();
            }

            protected function createHttpClient(): HttpClientInterface
            {
                return $this->fakeHttpClient;
            }
        };
    }

    private static function response(int $statusCode, string $content): HttpResponse
    {
        return new HttpResponse($content, $statusCode, []);
    }

    private static function isNode(HttpRequestInterface $request, string $tag): bool
    {
        return str_starts_with($request->getUrl(), 'http://node-' . strtolower($tag) . '/');
    }

    private static function nodeTags(array $requests): array
    {
        return array_map(fn (HttpRequestInterface $request) => strtoupper(substr(parse_url($request->getUrl(), PHP_URL_HOST), 5)), $requests);
    }

    public function testTopologyUpdatedEventCarriesReason(): void
    {
        $store = $this->getDocumentStore();
        try {
            $executor = $store->getRequestExecutor();

            $reasons = [];
            $executor->addOnTopologyUpdatedListener(function ($sender, TopologyUpdatedEventArgs $event) use (&$reasons) {
                $this->assertNotNull($event->getTopology());
                $reasons[] = $event->getReason();
            });

            $parameters = new UpdateTopologyParameters($executor->getPreferredNode()->currentNode);
            $parameters->setDebugTag("test-reason");
            $executor->updateTopologyAsync($parameters);

            $this->assertEquals(["test-reason"], $reasons);
        } finally {
            $store->close();
        }
    }
}
