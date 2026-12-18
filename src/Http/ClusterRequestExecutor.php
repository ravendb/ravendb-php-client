<?php

namespace RavenDB\Http;

use RavenDB\Auth\AuthOptions;
use RavenDB\Constants\Headers;
use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Exceptions\UnsupportedOperationException;
use RavenDB\ServerWide\Commands\GetClusterTopologyCommand;
use RavenDB\ServerWide\Commands\GetTcpInfoCommand;
use RavenDB\Type\Url;
use RavenDB\Type\UrlArray;
use Throwable;

// !status: IN PROGRESS
class ClusterRequestExecutor extends RequestExecutor
{
//  private final Semaphore clusterTopologySemaphore = new Semaphore(1);

    protected function __construct(
        ?string $databaseName,
        ?AuthOptions $authOptions,
        DocumentConventions $conventions
//        ExecutorService executorService,
//        String[] initialUrls
    ) {
        parent::__construct(
            $databaseName,
            $authOptions,
            $conventions
//            executorService,
//            initialUrls
        );
        $this->topologyHeaderName = Headers::CLUSTER_TOPOLOGY_ETAG;
    }

    /**
     * @param array|UrlArray $initialUrls
     * @param string|null $databaseName
     * @param AuthOptions|null $authOptions
     * @param DocumentConventions|null $conventions
     * @return ClusterRequestExecutor
     */
    public static function create(
        $initialUrls,
        ?string $databaseName,
        ?AuthOptions $authOptions,
//        ExecutorService executorService,
        ?DocumentConventions $conventions = null
    ): ClusterRequestExecutor {
        $executor = new ClusterRequestExecutor(
            $databaseName,
            $authOptions,
            $conventions ?? DocumentConventions::getDefaultConventions(),
//            executorService,
//            initialUrls
        );

        $executor->disableClientConfigurationUpdates = true;
        $executor->_firstTopologyUpdate = function() use ($executor, $initialUrls) {
            $executor->firstTopologyUpdate($initialUrls, null);
        };

        return $executor;
    }

    public static function createForSingleNodeWithConfigurationUpdates(
        ?string $url,
        ?string $databaseName,
        ?AuthOptions $authOptions,
//        KeyStore certificate,
//        char[] keyPassword,
        DocumentConventions $conventions
    ): ClusterRequestExecutor {
        throw new UnsupportedOperationException();
    }

    public static function createForSingleNodeWithoutConfigurationUpdates(
        ?string $url,
        ?string $databaseName,
        ?AuthOptions $authOptions,
        DocumentConventions $conventions
    ): ClusterRequestExecutor {
        throw new UnsupportedOperationException();
    }

    public static function createForSingleNode(
        Url $url,
        ?AuthOptions $authOptions,
//        ExecutorService executorService,
        ?DocumentConventions $conventions = null
    ): ClusterRequestExecutor {
        $initialUrls = new UrlArray();
        $initialUrls->append($url);

        //@todo: implement following line
//        $url = $self::validateUrls($initialUrls, $certificate)[0];

//        ClusterRequestExecutor
        $executor = new ClusterRequestExecutor(
            "",
            $authOptions,
                $conventions ?? DocumentConventions::getDefaultConventions()
//            executorService,
//            $initialUrls
        );

        $serverNode = new ServerNode();
        $serverNode->setUrl($url);

        $topology = new Topology();
        $topology->setEtag(-1);

        $nodes = new ServerNodeList();
        $nodes->append($serverNode);
        $topology->setNodes($nodes);

        $nodeSelector = new NodeSelector($topology, $executor->timerClock());

        $executor->setNodeSelector($nodeSelector);
        $executor->topologyEtag = -2;
        $executor->disableClientConfigurationUpdates = true;
        $executor->disableTopologyUpdates = true;

        return $executor;
    }

    protected function performHealthCheck(ServerNode $serverNode, int $nodeIndex): void
    {
        $this->executeHealthCheckCommand(new GetTcpInfoCommand("health-check"), $serverNode, $nodeIndex);
    }

    public function updateTopologyAsync(?UpdateTopologyParameters $parameters = null): bool
    {
        if ($parameters == null) {
            throw new IllegalArgumentException("Parameters cannot be null");
        }

        if ($this->disposed) {
            return false;
        }

//            try {
//                boolean lockTaken = clusterTopologySemaphore.tryAcquire(parameters.getTimeoutInMs(), TimeUnit.MILLISECONDS);
//                if (!lockTaken) {
//                    return false;
//                }
//            } catch (InterruptedException e) {
//                throw new RuntimeException(e);
//            }
//
            try {
//                if (_disposed) {
//                    return false;
//                }

                $command = new GetClusterTopologyCommand($parameters->getDebugTag());

                $options = new ExecuteOptions();
                $options->setNodeIndex(null);
                $options->setChosenNode($parameters->getNode());
                $options->setShouldRetry(false);

                $this->execute($command, null, $options);

                /** @var ClusterTopologyResponse $results */
                $results = $command->getResult();

                $nodes = ServerNode::createFrom($results->getTopology());

                $newTopology = new Topology();
                $newTopology->setNodes($nodes);
                $newTopology->setEtag($results->getEtag());

                $this->trySavingTopologyToCache($newTopology);

                if ($this->nodeSelector == null) {
                    $this->nodeSelector = new NodeSelector($newTopology, $this->timerClock());

                    if ($this->getConventions()->getReadBalanceBehavior()->isFastestNode()) {
                        $this->nodeSelector->scheduleSpeedTest();
                    }
                } else if ($this->nodeSelector->onUpdateTopology($newTopology, $parameters->isForceUpdate())) {
                    $this->disposeAllFailedNodesTimers();
                    if ($this->getConventions()->getReadBalanceBehavior()->isFastestNode()) {
                        $this->nodeSelector->scheduleSpeedTest();
                    }
                }

                $this->topologyEtag = $this->nodeSelector->getTopology()->getEtag();

                $this->onTopologyUpdatedInvoke($newTopology, $parameters->getDebugTag());
            } catch (Throwable $e) {
                if (!$this->disposed) {
                    throw $e;
                }
            } finally {
//                clusterTopologySemaphore.release();
            }

            return true;
    }

//    protected CompletableFuture<Void> updateClientConfigurationAsync(ServerNode serverNode) {
//        return CompletableFuture.completedFuture(null);
//    }

    /**
     * @throws IllegalStateException
     */
    protected function getTopologyCacheFileName(): string
    {
        return $this->topologyHash . '.' . TopologyLocalCache::CLUSTER_EXTENSION;
    }

    protected function throwExceptions(?string $details): void {
        throw new IllegalStateException("Failed to retrieve cluster topology from all known nodes" . PHP_EOL . $details);
    }
}
