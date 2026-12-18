<?php

namespace RavenDB\Http;

use Closure;
use DateTime;
use Ds\Map as DSMap;
use Exception;
use Ramsey\Uuid\Uuid;
use RavenDB\Auth\AuthOptions;
use RavenDB\Constants\Headers;
use RavenDB\Constants\HttpStatusCode;
use RavenDB\Exceptions\ExecutionException;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Exceptions\MalformedURLException;
use RavenDB\Exceptions\RavenTimeoutException;
use RavenDB\Exceptions\TimeoutException;
use RavenDB\Extensions\HttpExtensions;
use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\DatabaseHealthCheckCommand;
use RavenDB\Documents\Session\BeforeRequestEventArgs;
use RavenDB\Documents\Session\FailedRequestEventArgs;
use RavenDB\Documents\Session\SessionInfo;
use RavenDB\Documents\Session\SucceedRequestEventArgs;
use RavenDB\Documents\Session\TopologyUpdatedEventArgs;
use RavenDB\Exceptions\AllTopologyNodesDownException;
use RavenDB\Exceptions\Database\DatabaseDoesNotExistException;
use RavenDB\Exceptions\ExceptionDispatcher;
use RavenDB\Exceptions\ExceptionSchema;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Exceptions\Security\AuthorizationException;
use RavenDB\Exceptions\UnsuccessfulRequestException;
use RavenDB\Extensions\JsonExtensions;
use RavenDB\Http\Adapter\HttpClient;
use RavenDB\Primitives\CleanCloseable;
use RavenDB\Primitives\ClosureArray;
use RavenDB\Primitives\EventHelper;
use RavenDB\Primitives\ExceptionsUtils;
use RavenDB\Primitives\Timer;
use RavenDB\Exceptions\RequestedNodeUnavailableException;
use RavenDB\ServerWide\Commands\GetDatabaseTopologyCommand;
use RavenDB\Type\Duration;
use RavenDB\Type\Url;
use RavenDB\Type\UrlArray;
use RavenDB\Utils\AtomicInteger;
use RavenDB\Utils\DateUtils;
use RavenDB\Utils\StringUtils;
use RavenDB\Utils\TimeUtils;
use RavenDB\Utils\UrlUtils;
use RavenDB\Documents\Operations\Configuration\GetClientConfigurationResult;
use RavenDB\Documents\Operations\Configuration\GetClientConfigurationCommand;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Throwable;

// !status: IN PROGRESS
class RequestExecutor implements CleanCloseable
{
    private static ?string $GLOBAL_APPLICATION_IDENTIFIER = null;

    private static int $INITIAL_TOPOLOGY_ETAG = -2;

//    public static Consumer<HttpClientBuilder> configureHttpClient = null;
//
//    private static final GetStatisticsOperation backwardCompatibilityFailureCheckOperation = new GetStatisticsOperation("failure=check");
//
//    private static final DatabaseHealthCheckOperation failureCheckOperation = new DatabaseHealthCheckOperation();
//    private static Set<String> _useOldFailureCheckOperation = ConcurrentHashMap.newKeySet();
//
//    /**
//     * Extension point to plug - in request post processing like adding proxy etc.
//     */
//    public static Consumer<HttpRequestBase> requestPostProcessor = null;

    public const CLIENT_VERSION = "5.4.0";

//    private static final ConcurrentMap<String, CloseableHttpClient> globalHttpClientWithCompression = new ConcurrentHashMap<>();
//    private static final ConcurrentMap<String, CloseableHttpClient> globalHttpClientWithoutCompression = new ConcurrentHashMap<>();
//
//    private final Semaphore _updateDatabaseTopologySemaphore = new Semaphore(1);
//
//    private final Semaphore _updateClientConfigurationSemaphore = new Semaphore(1);
//
//    private final ConcurrentMap<ServerNode, NodeStatus> _failedNodesTimers = new ConcurrentHashMap<>();

    private const UPDATE_TOPOLOGY_PERIOD_IN_MS = 300_000;
    private const FAILED_NODE_INITIAL_CHECK_IN_MS = 100;
    private const FAILED_NODE_MAX_CHECK_IN_MS = 5_000;

    private Closure $clock;
    private ?Timer $updateTopologyTimer = null;
    /** @var array<string, Timer> */
    private array $failedNodesTimers = [];
    private bool $runningDueTimers = false;
    protected string $topologyHeaderName = Headers::TOPOLOGY_ETAG;

    private string $databaseName;

    public function getDatabaseName(): string
    {
        return $this->databaseName;
    }

    public function setDatabaseName(string $databaseName): void
    {
        $this->databaseName = $databaseName;
    }

    private ?AuthOptions $authOptions = null;

    public function getAuthOptions(): ?AuthOptions
    {
        return $this->authOptions;
    }

    public function setAuthOptions(AuthOptions $authOptions): void
    {
        $this->authOptions = $authOptions;
    }

//
//    private static final Log logger = LogFactory.getLog(RequestExecutor.class);
    private DateTime $lastReturnedResponse;
//
//    protected final ExecutorService _executorService;

    private ?HttpCache $cache = null;

    private ?ServerNode $topologyTakenFromNode = null;

    public function getCache(): ?HttpCache
    {
        return $this->cache;
    }

    public ?AggressiveCacheOptions $aggressiveCaching = null;

    public function getTopology(): ?Topology
    {
        return $this->nodeSelector != null ? $this->nodeSelector->getTopology() : null;
    }

    private ?HttpClientInterface $httpClient = null;

    private function getHttpClient(): HttpClientInterface
    {
        if ($this->httpClient == null) {
            $this->httpClient = $this->createHttpClient();
        }

        return $this->httpClient;
    }


    public function getTopologyNodes(): ?ServerNodeList
    {
        if ($this->getTopology()) {
            return $this->getTopology()->getNodes();
        }

        return null;
    }

//    private volatile Timer _updateTopologyTimer;

    protected ?NodeSelector $nodeSelector = null;

    public function getNodeSelector(): ?NodeSelector
    {
        return $this->nodeSelector;
    }

    public function setNodeSelector(?NodeSelector $nodeSelector): void
    {
        $this->nodeSelector = $nodeSelector;
    }
    private ?Duration $defaultTimeout = null;

    public AtomicInteger $numberOfServerRequests;

    /**
     * @throws DatabaseDoesNotExistException
     */
    public function getUrl(): ?string
    {
        if ($this->nodeSelector == null) {
            return null;
        }

        $preferredNode = $this->nodeSelector->getPreferredNode();

        return $preferredNode != null ? $preferredNode->currentNode->getUrl() : null;
    }



    protected int $topologyEtag = -2;
    protected ?string $topologyHash = null;

    public function getTopologyEtag(): int
    {
        return $this->topologyEtag;
    }

    protected int $clientConfigurationEtag = 0;

    public function getClientConfigurationEtag(): int
    {
        return $this->clientConfigurationEtag;
    }

    private DocumentConventions $conventions;

    protected bool $disableTopologyUpdates = false;

    protected bool $disableClientConfigurationUpdates = false;

    protected string $lastServerVersion = '';

    public function getLastServerVersion(): string
    {
        return $this->lastServerVersion;
    }

    public function getDefaultTimeout(): ?Duration
    {
        return $this->defaultTimeout;
    }

    public function setDefaultTimeout(?Duration $timeout): void
    {
        $this->defaultTimeout = $timeout;
    }

    private ?Duration $secondBroadcastAttemptTimeout = null;

    public function getSecondBroadcastAttemptTimeout(): ?Duration {
        return $this->secondBroadcastAttemptTimeout;
    }

    public function setSecondBroadcastAttemptTimeout(?Duration $secondBroadcastAttemptTimeout): void
    {
        $this->secondBroadcastAttemptTimeout = $secondBroadcastAttemptTimeout;
    }

    private ?Duration $firstBroadcastAttemptTimeout = null;

    public function getFirstBroadcastAttemptTimeout(): ?Duration
    {
        return $this->firstBroadcastAttemptTimeout;
    }

    public function setFirstBroadcastAttemptTimeout(Duration $firstBroadcastAttemptTimeout): void
    {
        $this->firstBroadcastAttemptTimeout = $firstBroadcastAttemptTimeout;
    }

    private ClosureArray $onFailedRequest;

    public function addOnFailedRequestListener(Closure $handler): void
    {
        $this->onFailedRequest->append($handler);
    }

    public function removeOnFailedRequestListener(Closure $handler): void
    {
        $this->onFailedRequest->removeValue($handler);
    }

    private ?ClosureArray $onBeforeRequest = null;

    public function addOnBeforeRequestListener(Closure $handler): void
    {
        $this->onBeforeRequest->append($handler);
    }

    public function removeOnBeforeRequestListener(Closure $handler): void
    {
        $this->onBeforeRequest->removeValue($handler);
    }

    private ?ClosureArray $onSucceedRequest = null;

    public function addOnSucceedRequestListener(Closure $handler): void
    {
        $this->onSucceedRequest->append($handler);
    }

    public function removeOnSucceedRequestListener(Closure $handler): void
    {
        $this->onSucceedRequest->removeValue($handler);
    }

    private  ClosureArray $onTopologyUpdated;

    public function addOnTopologyUpdatedListener(Closure $handler): void
    {
        $this->onTopologyUpdated->append($handler);
    }

    public function removeOnTopologyUpdatedListener(Closure $handler): void
    {
        $this->onTopologyUpdated->removeValue($handler);
    }

    private function onFailedRequestInvoke(
        string $url,
        ?Throwable $e,
        ?HttpResponseInterface $response = null,
        ?HttpRequestInterface $request = null
    ): void {
        EventHelper::invoke($this->onFailedRequest, $this, new FailedRequestEventArgs($this->databaseName, $url, $e, $response, $request));
    }

    protected function createHttpClient(): HttpClientInterface
    {
        $clientOptions = [];

        if ($this->authOptions && $this->authOptions->getType()->isPem()) {
            if (!empty($this->authOptions->getCertificatePath())) {
                $clientOptions['local_cert'] = $this->authOptions->getCertificatePath();
            }

            if (!empty($this->authOptions->getPassword())) {
                $clientOptions['passphrase'] = $this->authOptions->getPassword();
            }

            if (!empty($this->authOptions->getCaPath())) {
                $clientOptions['capath'] = $this->authOptions->getCaPath();
            }

            if (!empty($this->authOptions->getCaFile())) {
                $clientOptions['cafile'] = $this->authOptions->getCaFile();
            }
        }

        $createHttpClient = $this->conventions->getCreateHttpClient();
        if ($createHttpClient !== null) {
            return $createHttpClient($clientOptions);
        }

        return new HttpClient(
            $clientOptions,
            $this->conventions->isUseHttpCompression() ? $this->conventions->getHttpCompressionAlgorithm() : null,
            $this->conventions->isUseHttpDecompression()
        );
    }

//    private function getHttpClientName(): string
//    {
//        if ($this->certificate != null) {
//            return CertificateUtils::extractThumbprintFromCertificate($this->certificate);
//        }
//        return "";
//    }

//    private ConcurrentMap<String, CloseableHttpClient> getHttpClientCache() {
//        return conventions.isUseCompression() ? globalHttpClientWithCompression : globalHttpClientWithoutCompression;
//    }

    public function getConventions(): DocumentConventions
    {
        return $this->conventions;
    }

//    public KeyStore getCertificate() {
//        return certificate;
//    }
//
//    public char[] getKeyPassword() {
//        return keyPassword;
//    }
//
//    public KeyStore getTrustStore() {
//        return trustStore;
//    }

    protected function __construct(
        ?string $databaseName,
        ?AuthOptions $authOptions,
        DocumentConventions $conventions
    ) {
        self::$GLOBAL_APPLICATION_IDENTIFIER = Uuid::uuid4();

        $this->onTopologyUpdated = new ClosureArray();
        $this->onBeforeRequest = new ClosureArray();
        $this->onSucceedRequest = new ClosureArray();
        $this->onFailedRequest = new ClosureArray();

        $this->numberOfServerRequests = new AtomicInteger(0);

        $this->cache = new HttpCache($conventions->getMaxHttpCacheSize());
        $this->databaseName = $databaseName ?? '';
        $this->authOptions = $authOptions;

        $this->clock = Timer::monotonicClock();
        $this->lastReturnedResponse = DateUtils::now();
        $this->conventions = clone $conventions;
        $this->defaultTimeout = $conventions->getRequestTimeout();
        $this->secondBroadcastAttemptTimeout = $conventions->getSecondBroadcastAttemptTimeout();
        $this->firstBroadcastAttemptTimeout = $conventions->getFirstBroadcastAttemptTimeout();
    }

    /**
     * @param UrlArray|array $initialUrls
     * @param string|null $databaseName
     * @param AuthOptions|null $authOptions
     * @param DocumentConventions $conventions
     * @return RequestExecutor
     * @throws Throwable
     */
    public static function create(
        $initialUrls,
        ?string $databaseName,
        ?AuthOptions $authOptions,
        DocumentConventions $conventions
    ): RequestExecutor {
        if (is_array($initialUrls)) {
            $initialUrls = UrlArray::fromArray($initialUrls);
        }

        $executor = new RequestExecutor(
              $databaseName,
              $authOptions,
              $conventions
        );

        $executor->firstTopologyUpdate($initialUrls, self::$GLOBAL_APPLICATION_IDENTIFIER);

        return $executor;
    }

    public static function createForSingleNodeWithConfigurationUpdates(
        ?string $url,
        ?string $databaseName,
        ?AuthOptions $authOptions,
        DocumentConventions $conventions
    ): RequestExecutor {
        $executor = self::createForSingleNodeWithoutConfigurationUpdates(
            $url,
            $databaseName, $authOptions,
            $conventions
        );
        $executor->disableClientConfigurationUpdates = false;
        return $executor;
    }

    public static function createForSingleNodeWithoutConfigurationUpdates(
        ?string $url,
        ?string $databaseName,
        ?AuthOptions $authOptions,
        DocumentConventions $conventions
    ): RequestExecutor {
        $initialUrls = self::validateUrls([$url], $authOptions);

        $executor = new RequestExecutor(
            $databaseName,
            $authOptions,
            $conventions
        );

        $topology = new Topology();
        $topology->setEtag(-1);

        $serverNode = new ServerNode();
        $serverNode->setDatabase($databaseName);
        $serverNode->setUrl($initialUrls[0]);

        $topology->setNodes([$serverNode]);

        $executor->setNodeSelector(new NodeSelector($topology, $executor->timerClock()));
        $executor->topologyEtag = self::$INITIAL_TOPOLOGY_ETAG;
        $executor->disableTopologyUpdates = true;
        $executor->disableClientConfigurationUpdates = true;

        return $executor;
    }

    protected function updateClientConfigurationAsync(?ServerNode $serverNode): ?Closure
    {
        if ($this->disposed) {
            return null;
        }

        $self = & $this;
        return function() use ($self, $serverNode) {

            $oldDisableClientConfigurationUpdates = $self->disableClientConfigurationUpdates;
            $self->disableClientConfigurationUpdates = true;

            try {
                if ($self->disposed) {
                    return;
                }

                $command = new GetClientConfigurationCommand();

                $options = new ExecuteOptions();
                $options->setChosenNode($serverNode);
                $options->setShouldRetry(false);
                $self->execute($command, null, $options);

                /** @var GetClientConfigurationResult $result */
                $result = $command->getResult();
                if ($result == null) {
                    return;
                }

                $self->conventions->updateFrom($result->getConfiguration());
                $self->clientConfigurationEtag = $result->getEtag();
            } finally {
                $self->disableClientConfigurationUpdates = $oldDisableClientConfigurationUpdates;
            }
        };
    }

    public function updateTopologyAsync(?UpdateTopologyParameters $parameters = null): bool
    {
        if ($parameters == null) {
            throw new IllegalArgumentException("Parameters cannot be null");
        }

        if ($this->disableTopologyUpdates) {
            return false;
        }

        if ($this->disposed) {
            return false;
        }

            // prevent double topology updates if execution takes too much time
            // --> in cases with transient issues
//            try {
//                $lockTaken = _updateDatabaseTopologySemaphore.tryAcquire(parameters.getTimeoutInMs(), TimeUnit.MILLISECONDS);
//                if (!lockTaken) {
//                    return false;
//                }
//            } catch (InterruptedException e) {
//                throw new RuntimeException(e);
//            }
//
            try {

//                if ($this->disposed) {
//                    return false;
//                }

                $command = new GetDatabaseTopologyCommand(
                    $parameters->getDebugTag(),
                    $this->getConventions()->isSendApplicationIdentifier() ? $parameters->getApplicationIdentifier() : null
                );
                $options = new ExecuteOptions();
                $options->setNodeIndex(null);
                $options->setChosenNode($parameters->getNode());
                $options->setShouldRetry(false);

                $this->execute($command, null, $options);
                $topology = $command->getResult();

                $this->trySavingTopologyToCache($topology);

                if ($this->nodeSelector == null) {
                    $this->nodeSelector = new NodeSelector($topology, $this->timerClock());

                    if ($this->conventions->getReadBalanceBehavior()->isFastestNode()) {
                        $this->nodeSelector->scheduleSpeedTest();
                    }
                } else if ($this->nodeSelector->onUpdateTopology($topology, $parameters->isForceUpdate())) {
                    $this->disposeAllFailedNodesTimers();
                    if ($this->conventions->getReadBalanceBehavior()->isFastestNode()) {
                        $this->nodeSelector->scheduleSpeedTest();
                    }
                }

                $this->topologyEtag = $this->nodeSelector->getTopology()->getEtag();

                $this->onTopologyUpdatedInvoke($topology, $parameters->getDebugTag());
            } catch (Throwable $e) {
                if (!$this->disposed) {
                    throw $e;
                }
            } finally {
//                _updateDatabaseTopologySemaphore.release();
            }

            return true;
    }

//    protected void disposeAllFailedNodesTimers() {
//        _failedNodesTimers.forEach((node, status) -> status.close());
//        _failedNodesTimers.clear();
//    }

    public function execute(
        RavenCommand $command,
        ?SessionInfo $sessionInfo = null,
        ?ExecuteOptions $options = null
    ): void {
        if ($options) {
            $this->executeOnSpecificNode($command, $sessionInfo, $options);
            return;
        }

        $this->ensureFirstTopologyUpdate();

        $this->runDueTimers();

        $currentIndexAndNode = $this->chooseNodeForRequest($command, $sessionInfo);

        $executeOptions = new ExecuteOptions();
        $executeOptions->setNodeIndex($currentIndexAndNode->currentIndex);
        $executeOptions->setChosenNode($currentIndexAndNode->currentNode);
        $executeOptions->setShouldRetry(true);

        $this->executeOnSpecificNode($command, $sessionInfo, $executeOptions);
    }

    public function ensureFirstTopologyUpdate(): void
    {
        if ($this->_firstTopologyUpdate !== null && !$this->disableTopologyUpdates) {
            $topologyUpdate = $this->_firstTopologyUpdate;
            $topologyUpdate();
            $this->_firstTopologyUpdate = null;
        }
    }

    public function chooseNodeForRequest(?RavenCommand $cmd, ?SessionInfo $sessionInfo): CurrentIndexAndNode
    {
        if (!$this->disableTopologyUpdates) {
            // when we disable topology updates we cannot rely on the node tag,
            // because the initial topology will not have them

            if (StringUtils::isNotBlank($cmd->getSelectedNodeTag())) {
                return $this->nodeSelector->getRequestedNode($cmd->getSelectedNodeTag());
            }
        }

        if ($this->conventions->getLoadBalanceBehavior()->isUseSessionContext()) {
            if ($sessionInfo != null && $sessionInfo->canUseLoadBalanceBehavior()) {
                return $this->nodeSelector->getNodeBySessionId($sessionInfo->getSessionId());
            }
        }

        if (!$cmd->isReadRequest()) {
            return $this->nodeSelector->getPreferredNode();
        }

        switch ($this->conventions->getReadBalanceBehavior()->getValue()) {
            case ReadBalanceBehavior::NONE:
                return $this->nodeSelector->getPreferredNode();
            case ReadBalanceBehavior::ROUND_ROBIN:
                return $this->nodeSelector->getNodeBySessionId($sessionInfo != null ? $sessionInfo->getSessionId() : 0);
            case ReadBalanceBehavior::FASTEST_NODE:
                return $this->nodeSelector->getFastestNode();
            default:
                throw new IllegalArgumentException();
        }
    }

    private function executeOnSpecificNode(
        RavenCommand $command,
        ?SessionInfo $sessionInfo,
        ExecuteOptions $options
    ): void {
        if ($command->failoverTopologyEtag == self::$INITIAL_TOPOLOGY_ETAG) {
            $command->failoverTopologyEtag = self::$INITIAL_TOPOLOGY_ETAG;
            if ($this->nodeSelector != null && $this->nodeSelector->getTopology() != null) {
                $topology = $this->nodeSelector->getTopology();
                if ($topology->getEtag() != null) {
                    $command->failoverTopologyEtag = $topology->getEtag();
                }
            }
        }

        $request = $this->createRequest($options->getChosenNode(), $command);

        if ($request == null) {
            return;
        }

        $noCaching = $sessionInfo != null && $sessionInfo->isNoCaching();

        $cachedChangeVector = null;
        $cachedValue = null;

        $url = $command->createUrl($options->getChosenNode());
        $cachedItem = $this->getFromCache($command, !$noCaching, $url,  $cachedChangeVector, $cachedValue);

        try {
            if ($cachedChangeVector != null) {
                if ($this->tryGetFromCache($command, $cachedItem, $cachedValue)) {
                    return;
                }
            }

            $this->setRequestHeaders($sessionInfo, $cachedChangeVector, $request);

            $command->setNumberOfAttempts($command->getNumberOfAttempts() + 1);
            $attemptNum = $command->getNumberOfAttempts();
            EventHelper::invoke($this->onBeforeRequest, $this, new BeforeRequestEventArgs($this->databaseName, $url, $request, $attemptNum));

            $response = $this->sendRequestToServer(
                $options->getChosenNode(),
                $options->getNodeIndex(),
                $command,
                $options->isShouldRetry(),
                $sessionInfo,
                $request
            );

            if ($response == null) {
                return ;
            }

            $refreshTask = $this->refreshIfNeeded($options->getChosenNode(), $response);

            $command->setStatusCode($response->getStatusCode());

            $responseDispose = ResponseDisposeHandling::automatic();

            try {
                if ($response->getStatusCode() == HttpStatusCode::NOT_MODIFIED) {
                    EventHelper::invoke($this->onSucceedRequest, $this, new SucceedRequestEventArgs($this->databaseName, $url, $response, $request, $attemptNum));

                    $cachedItem->notModified();

                    try {
                        if ($command->getResponseType()->isObject()) {
                            $command->setResponse($cachedValue, true);
                        }
                    } catch (Throwable $e) {
                        throw ExceptionsUtils::unwrapException($e);
                    }

                    return;
                }

                if ($response->getStatusCode() >= 400) {
                    if (!$this->handleUnsuccessfulResponse(
                        $options->getChosenNode(),
                        $options->getNodeIndex(),
                        $command,
                        $request,
                        $response,
                        $url,
                        $sessionInfo,
                        $options->isShouldRetry()
                    )) {
                        $dbMissingHeader = $response->getFirstHeader("Database-Missing");
                        if ($dbMissingHeader != null) {
                            throw new DatabaseDoesNotExistException($dbMissingHeader);
                        }

                        $this->throwFailedToContactAllNodes($command, $request);
                    }
                    return; // we either handled this already in the unsuccessful response or we are throwing
                }

                EventHelper::invoke($this->onSucceedRequest, $this, new SucceedRequestEventArgs($this->databaseName, $url, $response, $request, $attemptNum));

                $responseDispose = $command->processResponse($this->cache, $response, $request->getUrl());
                $this->lastReturnedResponse = DateUtils::now();
            } finally {
                if ($responseDispose->isAutomatic()) {
                    // @todo: check what to do with this - initial idea is to do nothing 'cause this is Java
//                    IOUtils::closeQuietly($response, null);
                }

                try {
                    $refreshTask->wait();
                } catch (Throwable $e) {
                    //noinspection ThrowFromFinallyBlock
                    throw ExceptionsUtils::unwrapException($e);
                }
            }
        } finally {
            $cachedItem->close();
        }
    }

    private function createRequest(ServerNode $serverNode, RavenCommand $command): ?HttpRequestInterface
    {
        $request = $command->createRequest($serverNode);

        if ($request == null) {
            return null;
        }

        $url = $request->getUrl();

//        @todo: Implement following code
//        if ($this->requestPostProcessor != null) {
//            $requestPostProcessor = $this->requestPostProcessor;
//            $requestPostProcessor($request);
//        }

        if ($command instanceof RaftCommandInterface) {
            /** @var RaftCommandInterface $raftCommand */
            $raftCommand = $command;

            $url = UrlUtils::appendQuery($url, 'raft-request-id', $raftCommand->getRaftUniqueRequestId());
        }

        if ($this->shouldBroadcast($command)) {
            $command->setTimeout($command->getTimeout() ?? $this->firstBroadcastAttemptTimeout);
        }

        $request->setUrl($url);

        return $request;
    }
//    public <TResult> void execute(RavenCommand<TResult> command) {
//        execute(command, null);
//    }
//
//    public <TResult> void execute(RavenCommand<TResult> command, SessionInfo sessionInfo) {
//        CompletableFuture<Void> topologyUpdate = _firstTopologyUpdate;
//        if (topologyUpdate != null &&
//                (topologyUpdate.isDone() && !topologyUpdate.isCompletedExceptionally() && !topologyUpdate.isCancelled())
//                || _disableTopologyUpdates) {
//            CurrentIndexAndNode currentIndexAndNode = chooseNodeForRequest(command, sessionInfo);
//            execute(currentIndexAndNode.currentNode, currentIndexAndNode.currentIndex, command, true, sessionInfo);
//        } else {
//            unlikelyExecute(command, topologyUpdate, sessionInfo);
//        }
//    }
//
//    public <TResult> CurrentIndexAndNode chooseNodeForRequest(RavenCommand<TResult> cmd, SessionInfo sessionInfo) {
//        if (!_disableTopologyUpdates) {
//            // when we disable topology updates we cannot rely on the node tag,
//            // because the initial topology will not have them
//
//            if (StringUtils.isNotBlank(cmd.getSelectedNodeTag())) {
//                return _nodeSelector.getRequestedNode(cmd.getSelectedNodeTag());
//            }
//        }
//
//        if (conventions.getLoadBalanceBehavior() == LoadBalanceBehavior.USE_SESSION_CONTEXT) {
//            if (sessionInfo != null && sessionInfo.canUseLoadBalanceBehavior()) {
//                return _nodeSelector.getNodeBySessionId(sessionInfo.getSessionId());
//            }
//        }
//
//        if (!cmd.isReadRequest()) {
//            return _nodeSelector.getPreferredNode();
//        }
//
//        switch (conventions.getReadBalanceBehavior()) {
//            case NONE:
//                return _nodeSelector.getPreferredNode();
//            case ROUND_ROBIN:
//                return _nodeSelector.getNodeBySessionId(sessionInfo != null ? sessionInfo.getSessionId() : 0);
//            case FASTEST_NODE:
//                return _nodeSelector.getFastestNode();
//            default:
//                throw new IllegalArgumentException();
//        }
//    }
//
//    private <TResult> void unlikelyExecute(RavenCommand<TResult> command, CompletableFuture<Void> topologyUpdate, SessionInfo sessionInfo) {
//        waitForTopologyUpdate(topologyUpdate);
//
//        CurrentIndexAndNode currentIndexAndNode = chooseNodeForRequest(command, sessionInfo);
//        execute(currentIndexAndNode.currentNode, currentIndexAndNode.currentIndex, command, true, sessionInfo);
//    }

    private function waitForTopologyUpdate(?Closure $topologyUpdate = null): void
    {
//        try {
//            if (topologyUpdate == null || topologyUpdate.isCompletedExceptionally()) {
//                synchronized (this) {
//                    if (_firstTopologyUpdate == null || topologyUpdate == _firstTopologyUpdate) {
//                        if (_lastKnownUrls == null) {
//                            // shouldn't happen
//                            throw new IllegalStateException("No known topology and no previously known one, cannot proceed, likely a bug");
//                        }
//                        _firstTopologyUpdate = firstTopologyUpdate(_lastKnownUrls, null);
//                    }
//
//                    topologyUpdate = _firstTopologyUpdate;
//                }
//            }
//
//            topologyUpdate.get();
//        } catch (InterruptedException | ExecutionException e) {
//            synchronized (this) {
//                if (_firstTopologyUpdate == topologyUpdate) {
//                    _firstTopologyUpdate = null; // next request will raise it
//                }
//            }
//
//            throw ExceptionsUtils.unwrapException(e);
//        }
    }

//    private void updateTopologyCallback() {
//        Date time = new Date();
//        if (time.getTime() - _lastReturnedResponse.getTime() <= Duration.ofMinutes(5).toMillis()) {
//            return;
//        }
//
//        ServerNode serverNode;
//
//        try {
//            NodeSelector selector = _nodeSelector;
//            if (selector == null) {
//                return;
//            }
//            CurrentIndexAndNode preferredNode = selector.getPreferredNode();
//            serverNode = preferredNode.currentNode;
//        } catch (Exception e) {
//            if (logger.isInfoEnabled()) {
//                logger.info("Couldn't get preferred node Topology from _updateTopologyTimer", e);
//            }
//            return;
//        }
//
//        UpdateTopologyParameters updateParameters = new UpdateTopologyParameters(serverNode);
//        updateParameters.setTimeoutInMs(0);
//        updateParameters.setDebugTag("timer-callback");
//
//        updateTopologyAsync(updateParameters)
//                .exceptionally(ex -> {
//                    if (logger.isInfoEnabled()) {
//                        logger.info("Couldn't update topology from _updateTopologyTimer", ex);
//                    }
//                    return null;
//                });
//    }

    protected function firstTopologyUpdate(UrlArray $inputUrls, ?string $applicationIdentifier = null): void
    {
        $initialUrls = $this->validateUrls($inputUrls, $this->authOptions);
        $this->topologyHash = TopologyLocalCache::getTopologyHash(
            array_map(fn(Url $url) => $url->getValue(), $initialUrls->getArrayCopy())
        );

        $list = [];

            /** @var Url $url */
            foreach ($initialUrls as $url) {
                try {
                    $serverNode = new ServerNode();
                    $serverNode->setUrl($url);
                    $serverNode->setDatabase($this->databaseName);

                    $updateParameters = new UpdateTopologyParameters($serverNode);
                    $updateParameters->setTimeoutInMs(PHP_INT_MAX);
                    $updateParameters->setDebugTag("first-topology-update");
                    $updateParameters->setApplicationIdentifier($applicationIdentifier);

                    $this->updateTopologyAsync($updateParameters);

                    $this->initializeUpdateTopologyTimer();

                    $this->topologyTakenFromNode = $serverNode;
                    return;
                } catch (Throwable $e) {
                    if ($e instanceof ExecutionException && $e->getPrevious() instanceof AuthorizationException) {
                        // auth exceptions will always happen, on all nodes
                        // so errors immediately
                        $this->lastKnownUrls = $initialUrls;
                        throw $e->getCause();
                    }

                    if ($e instanceof ExecutionException && $e->getPrevious() instanceof DatabaseDoesNotExistException) {
                        // Will happen on all node in the cluster,
                        // so errors immediately
                        $this->lastKnownUrls = $initialUrls;
                        throw $e->getPrevious();
                    }

                    $list[$url->getValue()] = $e;
                }
            }

            if ($this->tryLoadTopologyFromCache()) {
                return;
            }

            $topology = new Topology();
            $topology->setEtag($this->topologyEtag);

            $topologyNodes = $this->getTopologyNodes();
            if ($topologyNodes == null) {
                $databaseName = $this->databaseName;
                $topologyNodes = array_map(function($url) use ($databaseName) {
                            $serverNode = new ServerNode();
                            $serverNode->setUrl($url);
                            $serverNode->setDatabase($databaseName);
                            $serverNode->setClusterTag("!");
                            return $serverNode;
                }, $initialUrls->getArrayCopy());
            }

            $topology->setNodes($topologyNodes);

            $this->nodeSelector = new NodeSelector($topology, $this->timerClock());

            if (!empty($initialUrls)) {
                $this->initializeUpdateTopologyTimer();
                return;
            }

            $this->lastKnownUrls = $initialUrls;

            $details = [];
            foreach ($list as $url => $exception) {
                $details[] = $url . ' -> ' . ($exception != null ? $exception->getMessage() : '');
            }
            $this->throwExceptions(implode(", ", $details));
    }

    protected function getTopologyCacheFileName(): string
    {
        return $this->databaseName . '.' . $this->topologyHash . '.' . TopologyLocalCache::DATABASE_EXTENSION;
    }

    protected function trySavingTopologyToCache(?Topology $topology): void
    {
        if ($this->topologyHash !== null) {
            TopologyLocalCache::trySaving($this->getTopologyCacheFileName(), $topology, $this->conventions);
        }
    }

    private function tryLoadTopologyFromCache(): bool
    {
        $cachedTopology = TopologyLocalCache::tryLoad($this->getTopologyCacheFileName(), $this->conventions);
        if ($cachedTopology === null) {
            return false;
        }

        $this->nodeSelector = new NodeSelector($cachedTopology);
        $this->topologyEtag = self::$INITIAL_TOPOLOGY_ETAG;
        return true;
    }

    protected function throwExceptions(?string $details): void
    {
        throw new IllegalStateException("Failed to retrieve database topology from all known nodes" . PHP_EOL . $details);
    }

    public static function validateUrls($initialUrls, ?AuthOptions $authOptions): UrlArray
    {
        if (is_array($initialUrls)) {
            try {
                $initialUrls = UrlArray::fromArray($initialUrls);
            } catch (MalformedURLException $e) {
                throw new IllegalArgumentException("'" . $e->getMessage() . "' is not a valid url");
            }
        }

        $cleanUrls = new UrlArray();
        $requireHttps = $authOptions != null;
        /** @var Url $url */
        foreach ($initialUrls as $url) {
            $cleanUrls->append( new Url(StringUtils::stripEnd($url->getValue(), "/")));
            $requireHttps |= "https://" == $url->getScheme();
        }

        if (!$requireHttps) {
            return $cleanUrls;
        }

        /** @var Url $url */
        foreach ($initialUrls as $url) {
            if ($url->getScheme() != "http") {
                continue;
            }

            if ($authOptions != null) {
                throw new IllegalStateException("The url " . $url . " is using HTTP, but a certificate is specified, which require us to use HTTPS");
            }
            throw new IllegalStateException("The url " . $url . " is using HTTP, but other urls are using HTTPS, and mixing of HTTP and HTTPS is not allowed.");
        }

        return $cleanUrls;
    }

//    private void initializeUpdateTopologyTimer() {
//        if (_updateTopologyTimer != null) {
//            return;
//        }
//
//        synchronized (this) {
//            if (_updateTopologyTimer != null) {
//                return;
//            }
//
//            _updateTopologyTimer = new Timer(this::updateTopologyCallback, Duration.ofMinutes(1), Duration.ofMinutes(1), _executorService);
//        }
//    }
//
//    public <TResult> void execute(ServerNode chosenNode, Integer nodeIndex, RavenCommand<TResult> command, boolean shouldRetry, SessionInfo sessionInfo) {
//        execute(chosenNode, nodeIndex, command, shouldRetry, sessionInfo, null);
//    }
//
//    @SuppressWarnings({"ConstantConditions"})
//    public <TResult> void execute(ServerNode chosenNode, Integer nodeIndex, RavenCommand<TResult> command, boolean shouldRetry, SessionInfo sessionInfo, Reference<HttpRequestBase> requestRef) {
//        if (command.failoverTopologyEtag == INITIAL_TOPOLOGY_ETAG) {
//            command.failoverTopologyEtag = INITIAL_TOPOLOGY_ETAG;
//            if (_nodeSelector != null && _nodeSelector.getTopology() != null) {
//                Topology topology = _nodeSelector.getTopology();
//                if (topology.getEtag() != null) {
//                    command.failoverTopologyEtag = topology.getEtag();
//                }
//            }
//        }
//
//        Reference<String> urlRef = new Reference<>();
//        HttpRequestBase request = createRequest(chosenNode, command, urlRef);
//
//        if (request == null) {
//            return;
//        }
//
//        if (requestRef != null) {
//            requestRef.value = request;
//        }
//
//        if (request == null) {
//            return;
//        }
//
//        //noinspection SimplifiableConditionalExpression
//        boolean noCaching = sessionInfo != null ? sessionInfo.isNoCaching() : false;
//
//        Reference<String> cachedChangeVectorRef = new Reference<>();
//        Reference<String> cachedValue = new Reference<>();
//
//        try (HttpCache.ReleaseCacheItem cachedItem = getFromCache(command, !noCaching, urlRef.value, cachedChangeVectorRef, cachedValue)) {
//            if (cachedChangeVectorRef.value != null) {
//                if (tryGetFromCache(command, cachedItem, cachedValue.value)) {
//                    return;
//                }
//            }
//
//            setRequestHeaders(sessionInfo, cachedChangeVectorRef.value, request);
//
//            command.numberOfAttempts = command.numberOfAttempts + 1;
//            int attemptNum = command.numberOfAttempts;
//            EventHelper.invoke(_onBeforeRequest, this, new BeforeRequestEventArgs(_databaseName, urlRef.value, request, attemptNum));
//
//            CloseableHttpResponse response = sendRequestToServer(chosenNode, nodeIndex, command, shouldRetry, sessionInfo, request, urlRef.value);
//
//            if (response == null) {
//                return;
//            }
//
//            CompletableFuture<Void> refreshTask = refreshIfNeeded(chosenNode, response);
//
//            command.statusCode = response.getStatusLine().getStatusCode();
//
//            ResponseDisposeHandling responseDispose = ResponseDisposeHandling.AUTOMATIC;
//
//            try {
//                if (response.getStatusLine().getStatusCode() == HttpStatus.SC_NOT_MODIFIED) {
//                    EventHelper.invoke(_onSucceedRequest, this, new SucceedRequestEventArgs(_databaseName, urlRef.value, response, request, attemptNum));
//
//                    cachedItem.notModified();
//
//                    try {
//                        if (command.getResponseType() == RavenCommandResponseType.OBJECT) {
//                            command.setResponse(cachedValue.value, true);
//                        }
//                    } catch (IOException e) {
//                        throw ExceptionsUtils.unwrapException(e);
//                    }
//
//                    return;
//                }
//
//                if (response.getStatusLine().getStatusCode() >= 400) {
//                    if (!handleUnsuccessfulResponse(chosenNode, nodeIndex, command, request, response, urlRef.value, sessionInfo, shouldRetry)) {
//                        Header dbMissingHeader = response.getFirstHeader("Database-Missing");
//                        if (dbMissingHeader != null && dbMissingHeader.getValue() != null) {
//                            throw new DatabaseDoesNotExistException(dbMissingHeader.getValue());
//                        }
//
//                        throwFailedToContactAllNodes(command, request);
//                    }
//                    return; // we either handled this already in the unsuccessful response or we are throwing
//                }
//
//                EventHelper.invoke(_onSucceedRequest, this, new SucceedRequestEventArgs(_databaseName, urlRef.value, response, request, attemptNum));
//
//                responseDispose = command.processResponse(cache, response, urlRef.value);
//                _lastReturnedResponse = new Date();
//            } finally {
//                if (responseDispose == ResponseDisposeHandling.AUTOMATIC) {
//                    IOUtils.closeQuietly(response, null);
//                }
//
//                try {
//                    refreshTask.get();
//                } catch (Exception e) {
//                    //noinspection ThrowFromFinallyBlock
//                    throw ExceptionsUtils.unwrapException(e);
//                }
//            }
//        }
//    }

    private function refreshIfNeeded(?ServerNode $chosenNode, ?HttpResponse $response): CompletableFuture
    {
        $refreshTask = CompletableFuture::create();
        $refreshClientConfigurationTask = CompletableFuture::create();

        $refreshTopology = HttpExtensions::getBooleanHeader($response, Headers::REFRESH_TOPOLOGY) ?? false;
        $refreshClientConfiguration = HttpExtensions::getBooleanHeader($response, Headers::REFRESH_CLIENT_CONFIGURATION) ?? false;

        if ($refreshTopology) {
            $updateParameters = new UpdateTopologyParameters($chosenNode);
            $updateParameters->setTimeoutInMs(0);
            $updateParameters->setDebugTag("refresh-topology-header");
                $refreshTask->add([$this, 'updateTopologyAsync'], $updateParameters);
        }

        if ($refreshClientConfiguration) {
            $updateClientConfigurationAsync = $this->updateClientConfigurationAsync($chosenNode);
            if ($updateClientConfigurationAsync != null) {
                $refreshClientConfigurationTask->add($updateClientConfigurationAsync);
            }
        }

        return CompletableFuture::allOf($refreshTask, $refreshClientConfigurationTask);
    }

    /**
     * @throws \Exception
     */
    private function sendRequestToServer(
        ServerNode $chosenNode,
        ?int $nodeIndex,
        RavenCommand $command,
        bool $shouldRetry,
        ?SessionInfo $sessionInfo,
        HttpRequestInterface $request
    ): ?HttpResponseInterface {

        $this->numberOfServerRequests->incrementAndGet();

        $timeout = $command->getTimeout() ?? $this->defaultTimeout;
        $hasTimeout = $timeout != null && $timeout->toMillis() > 0;

        if ($hasTimeout) {
            $options = $request->getOptions();
            if (!array_key_exists('timeout', $options) && $timeout->getSeconds()) {
                $options['timeout'] = $timeout->getSeconds();
                $request->setOptions($options);
            }
        }

        try {
            return $this->send($chosenNode, $command, $sessionInfo, $request);
        } catch (Throwable $e) {
            if ($hasTimeout) {
                $e = new TimeoutException("The request for " . $request->getUrl() . " failed with timeout after " . TimeUtils::durationToTimeSpan($timeout), $e);
            }

            if (!$shouldRetry) {
                if ($hasTimeout) {
                    $failedNodes = $command->getFailedNodes() ?? new DSMap();
                    $failedNodes->put($chosenNode, $e);
                    $command->setFailedNodes($failedNodes);
                }

                throw ExceptionsUtils::unwrapException($e);
            }
        }

        if (!$this->handleServerDown($request->getUrl(), $chosenNode, $nodeIndex, $command, $request, null, $e, $sessionInfo, $shouldRetry)) {
            $this->throwFailedToContactAllNodes($command, $request);
        }

        return null;
    }

//    private <TResult> CloseableHttpResponse sendRequestToServer(ServerNode chosenNode, Integer nodeIndex, RavenCommand<TResult> command,
//                                                                boolean shouldRetry, SessionInfo sessionInfo, HttpRequestBase request, String url) {
//        try {
//            numberOfServerRequests.incrementAndGet();
//
//            Duration timeout = ObjectUtils.firstNonNull(command.getTimeout(), _defaultTimeout);
//            if (timeout != null) {
//                AggressiveCacheOptions callingTheadAggressiveCaching = aggressiveCaching.get();
//
//                CompletableFuture<CloseableHttpResponse> sendTask = CompletableFuture.supplyAsync(() -> {
//                    AggressiveCacheOptions aggressiveCacheOptionsToRestore = aggressiveCaching.get();
//
//                    try {
//                        aggressiveCaching.set(callingTheadAggressiveCaching);
//                        return send(chosenNode, command, sessionInfo, request);
//                    } catch (IOException e) {
//                        throw ExceptionsUtils.unwrapException(e);
//                    } finally {
//                        aggressiveCaching.set(aggressiveCacheOptionsToRestore);
//                    }
//                }, _executorService);
//
//                try {
//                    return sendTask.get(timeout.toMillis(), TimeUnit.MILLISECONDS);
//                } catch (InterruptedException e) {
//                    throw ExceptionsUtils.unwrapException(e);
//                } catch (TimeoutException e) {
//                    request.abort();
//
//                    net.ravendb.client.exceptions.TimeoutException timeoutException = new net.ravendb.client.exceptions.TimeoutException("The request for " + request.getURI() + " failed with timeout after " + TimeUtils.durationToTimeSpan(timeout), e);
//                    if (!shouldRetry) {
//                        if (command.getFailedNodes() == null) {
//                            command.setFailedNodes(new HashMap<>());
//                        }
//
//                        command.getFailedNodes().put(chosenNode, timeoutException);
//                        throw timeoutException;
//                    }
//
//                    if (!handleServerDown(url, chosenNode, nodeIndex, command, request, null, timeoutException, sessionInfo, shouldRetry)) {
//                        throwFailedToContactAllNodes(command, request);
//                    }
//
//                    return null;
//                } catch (ExecutionException e) {
//                    Throwable rootCause = ExceptionUtils.getRootCause(e);
//                    if (rootCause instanceof IOException) {
//                        throw (IOException) rootCause;
//                    }
//
//                    throw ExceptionsUtils.unwrapException(e);
//                }
//            } else {
//                return send(chosenNode, command, sessionInfo, request);
//            }
//        } catch (IOException e) {
//            if (!shouldRetry) {
//                throw ExceptionsUtils.unwrapException(e);
//            }
//
//            if (!handleServerDown(url, chosenNode, nodeIndex, command, request, null, e, sessionInfo, shouldRetry)) {
//                throwFailedToContactAllNodes(command, request);
//            }
//
//            return null;
//        }
//    }


    /**
     * @throws \RavenDB\Exceptions\InvalidResultAssignedToCommandException
     */
    private function send(
        ServerNode $chosenNode,
        RavenCommand $command,
        ?SessionInfo $sessionInfo,
        HttpRequestInterface $request
    ): HttpResponseInterface {
        $response = $this->shouldExecuteOnAll($chosenNode, $command)
            ? $this->executeOnAllToFigureOutTheFastest($chosenNode, $command, $request)
            : $command->send($this->getHttpClient(), $request);

        if ($chosenNode->shouldUpdateServerVersion()) {
            $serverVersion = $response->getFirstHeader(Headers::SERVER_VERSION);
            if ($serverVersion != null) {
                $chosenNode->updateServerVersion($serverVersion);
            }
        }

        $this->lastServerVersion = $chosenNode->getLastServerVersion();

        return $response;
    }
//    private <TResult> CloseableHttpResponse send(ServerNode chosenNode, RavenCommand<TResult> command, SessionInfo sessionInfo, HttpRequestBase request) throws IOException {
//        CloseableHttpResponse response = null;
//
//        if (shouldExecuteOnAll(chosenNode, command)) {
//            response = executeOnAllToFigureOutTheFastest(chosenNode, command);
//        } else {
//            response = command.send(getHttpClient(), request);
//        }
//
//        // PERF: The reason to avoid rechecking every time is that servers wont change so rapidly
//        //       and therefore we dimish its cost by orders of magnitude just doing it
//        //       once in a while. We dont care also about the potential race conditions that may happen
//        //       here mainly because the idea is to have a lax mechanism to recheck that is at least
//        //       orders of magnitude faster than currently.
//        if (chosenNode.shouldUpdateServerVersion()) {
//            String serverVersion = tryGetServerVersion(response);
//            if (serverVersion != null) {
//                chosenNode.updateServerVersion(serverVersion);
//
//            }
//        }
//
//        lastServerVersion = chosenNode.getLastServerVersion();
//
//        if (sessionInfo != null && sessionInfo.getLastClusterTransactionIndex() != null) {
//            // if we reach here it means that sometime a cluster transaction has occurred against this database.
//            // Since the current executed command can be dependent on that, we have to wait for the cluster transaction.
//            // But we can't do that if the server is an old one.
//
//            if (lastServerVersion == null || lastServerVersion.compareToIgnoreCase("4.1") < 0) {
//                throw new ClientVersionMismatchException("The server on " + chosenNode.getUrl() + " has an old version and can't perform " +
//                        "the command since this command dependent on a cluster transaction which this node doesn't support.");
//            }
//        }
//
//        return response;
//    }

    private function setRequestHeaders(?SessionInfo $sessionInfo, ?string $cachedChangeVector, HttpRequest &$request): void
    {
        if ($cachedChangeVector != null) {
            $request->addHeader(Headers::IF_NONE_MATCH, strval($cachedChangeVector));
        }

        if (!$this->disableClientConfigurationUpdates) {
            $request->addHeader(Headers::CLIENT_CONFIGURATION_ETAG, strval($this->clientConfigurationEtag));
        }

        if ($sessionInfo != null && $sessionInfo->getLastClusterTransactionIndex() != null) {
            $request->addHeader(Headers::LAST_KNOWN_CLUSTER_TRANSACTION_INDEX, strval($sessionInfo->getLastClusterTransactionIndex()));
        }

        if (!$this->disableTopologyUpdates) {
            $request->addHeader($this->topologyHeaderName, strval($this->topologyEtag));
        }

        if ($request->getFirstHeader(Headers::CLIENT_VERSION) == null) {
            $request->addHeader(Headers::CLIENT_VERSION, RequestExecutor::CLIENT_VERSION);
        }
    }

    private function tryGetFromCache(RavenCommand $command, ReleaseCacheItem $cachedItem, ?string $cachedValue): bool
    {
        // we don't have aggressive caching in PHP, so we will return false immediately from this method
        return false;

//        $aggressiveCacheOptions = $this->aggressiveCaching;
//        if ($aggressiveCacheOptions != null &&
//            $cachedItem->getAge()->compareTo($aggressiveCacheOptions->getDuration()) < 0 &&
//            (!$cachedItem->getMightHaveBeenModified() || $aggressiveCacheOptions->getMode()->isTrackChanges()) &&
//            $command->canCacheAggressively()
//        ) {
//            try {
//                if ($cachedItem->getItem()->flags->contains(ItemFlags::notFound())) {
//                    // if this is a cached delete, we only respect it if it _came_ from an aggressively cached
//                    // block, otherwise, we'll run the request again
//
//                    if ($cachedItem->getItem()->flags->contains(ItemFlags::aggressivelyCached())) {
//                        $command->setResponse($cachedValue, true);
//                        return true;
//                    }
//                } else {
//                    $command->setResponse($cachedValue, true);
//                    return true;
//                }
//            } catch (\Throwable $e) {
//                throw new RuntimeException($e);
//            }
//        }
//        return false;
    }

//    private static String tryGetServerVersion(CloseableHttpResponse response) {
//        Header serverVersionHeader = response.getFirstHeader(Constants.Headers.SERVER_VERSION);
//
//        if (serverVersionHeader != null) {
//            return serverVersionHeader.getValue();
//        }
//
//        return null;
//    }


    private function throwFailedToContactAllNodes(RavenCommand $command, HttpRequestInterface $request): void
    {
        if (($command->getFailedNodes() == null) || $command->getFailedNodes()->isEmpty()) { //precaution, should never happen at this point
            throw new IllegalStateException("Received unsuccessful response and couldn't recover from it. " .
                    "Also, no record of exceptions per failed nodes. This is weird and should not happen.");
        }

        if (count($command->getFailedNodes()) == 1) {
            throw ExceptionsUtils::unwrapException($command->getFailedNodes()->first()->value);
        }

        $message = 'Tried to send ' . $command->getResultClass() . " request via " . $request->getMethod()
                . ' ' . $request->getUrl() . " to all configured nodes in the topology, none of the attempt succeeded." . PHP_EOL;

        if ($this->topologyTakenFromNode != null) {
            $message .= "I was able to fetch " . $this->topologyTakenFromNode->getDatabase()
                    . " topology from " . $this->topologyTakenFromNode->getUrl() . "." . PHP_EOL;
        }

        $nodes = null;
        if ($this->nodeSelector != null && $this->nodeSelector->getTopology() != null) {
            $nodes = $this->nodeSelector->getTopology()->getNodes();
        }

        if ($nodes == null) {
            $message .= "Topology is empty.";
        } else {
            $message .= "Topology: ";

            foreach ($nodes as $node) {
                $exception = $command->getFailedNodes()->get($node);
                $message .= PHP_EOL .
                        "[Url: " . $node->getUrl() . ", " .
                        "ClusterTag: " . $node->getClusterTag() . ", " .
                        "ServerRole: " . $node->getServerRole() . ", " .
                        "Exception: " . ($exception != null ? $exception->getMessage() : "No exception") . "]";

            }
        }

        throw new AllTopologyNodesDownException($message);
    }

//    public boolean inSpeedTestPhase() {
//        return Optional.ofNullable(_nodeSelector).map(NodeSelector::inSpeedTestPhase).orElse(false);
//    }
//
//    private <TResult> boolean shouldExecuteOnAll(ServerNode chosenNode, RavenCommand<TResult> command) {
//        return conventions.getReadBalanceBehavior() == ReadBalanceBehavior.FASTEST_NODE &&
//                _nodeSelector != null &&
//                _nodeSelector.inSpeedTestPhase() &&
//                Optional.ofNullable(_nodeSelector)
//                        .map(NodeSelector::getTopology)
//                        .map(Topology::getNodes)
//                        .map(x -> x.size() > 1)
//                        .orElse(false) &&
//                command.isReadRequest() &&
//                command.getResponseType() == RavenCommandResponseType.OBJECT &&
//                chosenNode != null &&
//                !(command instanceof IBroadcast);
//    }
//
//    @SuppressWarnings("ConstantConditions")
//    private <TResult> CloseableHttpResponse executeOnAllToFigureOutTheFastest(ServerNode chosenNode, RavenCommand<TResult> command) {
//        AtomicInteger numberOfFailedTasks = new AtomicInteger();
//
//        CompletableFuture<IndexAndResponse> preferredTask = null;
//
//        List<ServerNode> nodes = _nodeSelector.getTopology().getNodes();
//        List<CompletableFuture<IndexAndResponse>> tasks = new ArrayList<>(Collections.nCopies(nodes.size(), null));
//
//        for (int i = 0; i < nodes.size(); i++) {
//            final int taskNumber = i;
//            numberOfServerRequests.incrementAndGet();
//
//            CompletableFuture<IndexAndResponse> task = CompletableFuture.supplyAsync(() -> {
//                try {
//                    Reference<String> strRef = new Reference<>();
//                    HttpRequestBase request = createRequest(nodes.get(taskNumber), command, strRef);
//                    setRequestHeaders(null, null, request);
//                    return new IndexAndResponse(taskNumber, command.send(getHttpClient(), request));
//                } catch (Exception e){
//                    numberOfFailedTasks.incrementAndGet();
//                    tasks.set(taskNumber, null);
//                    throw new RuntimeException("Request execution failed", e);
//                }
//            }, _executorService);
//
//            if (nodes.get(i).getClusterTag().equals(chosenNode.getClusterTag())) {
//                preferredTask = task;
//            } else {
//                task.thenAcceptAsync(result -> IOUtils.closeQuietly(result.response, null));
//            }
//
//            tasks.set(i, task);
//        }
//
//        while (numberOfFailedTasks.get() < tasks.size()) {
//            try {
//                IndexAndResponse fastest = (IndexAndResponse) CompletableFuture
//                        .anyOf(tasks.stream().filter(Objects::nonNull)
//                        .toArray(CompletableFuture[]::new))
//                        .get();
//                _nodeSelector.recordFastest(fastest.index, nodes.get(fastest.index));
//                break;
//            } catch (InterruptedException | ExecutionException e) {
//                for (int i = 0; i < nodes.size(); i++) {
//                    if (tasks.get(i).isCompletedExceptionally()) {
//                        numberOfFailedTasks.incrementAndGet();
//                        tasks.set(i, null);
//                    }
//                }
//            }
//        }
//
//        // we can reach here if the number of failed task equal to the number
//        // of the nodes, in which case we have nothing to do
//
//        try {
//            return preferredTask.get().response;
//        } catch (InterruptedException | ExecutionException e) {
//            throw ExceptionsUtils.unwrapException(e);
//        }
//    }

    private function getFromCache(RavenCommand $command, bool $useCache, string $url, ?string &$cachedChangeVector, ?string &$cachedValue): ReleaseCacheItem
    {
        if ($useCache && $command->canCache() && $command->isReadRequest() && $command->getResponseType()->isObject()) {
            return $this->cache->get($url, $cachedChangeVector, $cachedValue);
        }

        $cachedChangeVector = null;
        $cachedValue = null;
        return new ReleaseCacheItem();
    }

//    private <TResult> HttpRequestBase createRequest(ServerNode node, RavenCommand<TResult> command, Reference<String> url) {
//        try {
//            HttpRequestBase request = command.createRequest(node, url);
//            if (request == null) {
//                return null;
//            }
//            URI builder = new URI(url.value);
//
//            if (requestPostProcessor != null) {
//                requestPostProcessor.accept(request);
//            }
//
//            if (command instanceof IRaftCommand) {
//                IRaftCommand raftCommand = (IRaftCommand) command;
//
//                String raftRequestString = "raft-request-id=" + raftCommand.getRaftUniqueRequestId();
//
//                builder = new URI(builder.getQuery() != null ? builder.toString() + "&" + raftRequestString : builder.toString() + "?" + raftRequestString);
//            }
//
//            if (shouldBroadcast(command)) {
//                command.setTimeout(ObjectUtils.firstNonNull(command.getTimeout(), _firstBroadcastAttemptTimeout));
//            }
//
//            request.setURI(builder);
//
//            return request;
//        } catch (URISyntaxException e) {
//            throw new IllegalArgumentException("Unable to parse URL", e);
//        }
//    }

    private function handleUnsuccessfulResponse(
        ServerNode $chosenNode,
        ?int $nodeIndex,
        RavenCommand $command,
        HttpRequestInterface $request,
        HttpResponseInterface $response,
        string $url,
        ?SessionInfo $sessionInfo,
        bool $shouldRetry
    ): bool
    {
        try {
            switch ($response->getStatusCode()) {
                case HttpStatusCode::NOT_FOUND:
                    // @todo: implement cache
                    $this->cache->setNotFound($url, $this->aggressiveCaching != null);
                    if ($command->getResponseType()->isEmpty()) {
                        return true;
                    }

                    if ($command->getResponseType()->isObject()) {
                        $command->setResponse(null, false);
                    } else {
                        $command->setResponseRaw($response);
                    }

                    return true;

                case HttpStatusCode::FORBIDDEN:

                    $msg = $this->tryGetResponseOfError($response);

                    $errorMessage = "Forbidden access to ";
                    $errorMessage .= $chosenNode->getDatabase();
                    $errorMessage .= "@";
                    $errorMessage .= $chosenNode->getUrl();
                    $errorMessage .= ", ";

                    if ($this->authOptions == null) {
                        $errorMessage .= "a certificate is required. ";
                    } else {
                        $errorMessage .= "certificate does not have permission to access it or is unknown. ";
                    }

                    $errorMessage .= "Method: ";
                    $errorMessage .= $request->getMethod();
                    $errorMessage .= ', Request: ';
                    $errorMessage .= $request->getUrl();
                    $errorMessage .= PHP_EOL;
                    $errorMessage .= $msg;

                    throw new AuthorizationException($errorMessage);


                case HttpStatusCode::GONE: // request not relevant for the chosen node - the database has been moved to a different one
                    if (!$shouldRetry) {
                        return false;
                    }

                    $this->markFailedWithNode($command, $chosenNode, $nodeIndex, new UnsuccessfulRequestException(
                        "Request to '" . $request->getUrl() . "' (" . $request->getMethod() . ") is not relevant for this node anymore."
                    ));

                    $indexAndNode = $this->chooseNodeForRequest($command, $sessionInfo);

                    if ($command->isFailedWithNode($indexAndNode->currentNode)) {
                        // we tried all the nodes, let's try to update topology and retry one more time
                        $updateParameters = new UpdateTopologyParameters($chosenNode);
                        $updateParameters->setTimeoutInMs(60_000);
                        $updateParameters->setForceUpdate(true);
                        $updateParameters->setDebugTag("handle-unsuccessful-response");
                        if (!$this->updateTopologyAsync($updateParameters)) {
                            return false;
                        }

                        $command->getFailedNodes()->clear();
                        $indexAndNode = $this->chooseNodeForRequest($command, $sessionInfo);

                        $this->executeOnNode($indexAndNode->currentIndex, $indexAndNode->currentNode, $command, $sessionInfo, false);
                        return true;
                    }

                    $this->executeOnNode($indexAndNode->currentIndex, $indexAndNode->currentNode, $command, $sessionInfo, true);
                    return true;

                case HttpStatusCode::GATEWAY_TIMEOUT:
                case HttpStatusCode::REQUEST_TIMEOUT:
                case HttpStatusCode::BAD_GATEWAY:
                case HttpStatusCode::SERVICE_UNAVAILABLE:
                    return $this->handleServerDown(
                        $url,
                        $chosenNode,
                        $nodeIndex,
                        $command,
                        $request,
                        $response,
                        null,
                        $sessionInfo,
                        $shouldRetry
                    );
                case HttpStatusCode::CONFLICT:
                    $this->handleConflict($response);
                    break;
                case HttpStatusCode::TOO_EARLY:
                    if (!$shouldRetry) {
                        return false;
                    }

                    $this->markFailedWithNode($command, $chosenNode, $nodeIndex, new UnsuccessfulRequestException(
                        "Request to '" . $request->getUrl() . "' (" . $request->getMethod() . ") is processing and not yet available on that node."
                    ));

                    $nextNode = $this->chooseNodeForRequest($command, $sessionInfo);
                    $this->executeOnNode($nextNode->currentIndex, $nextNode->currentNode, $command, $sessionInfo, true);

                    $this->nodeSelector->restoreNodeIndex($chosenNode);

                    return true;

                default:
                    $command->onResponseFailure($response);
                    ExceptionDispatcher::throwException($response);
                    break;
            }
        } catch (Throwable $e) {
            throw ExceptionsUtils::unwrapException($e);
        }

        return false;
    }

    private function tryGetResponseOfError(HttpResponseInterface $response): string
    {
        try {
            return $response->getContent();
        } catch (Throwable $exception) {
            return "Could not read request: " . $exception->getMessage();
        }

    }


    private static function handleConflict(HttpResponseInterface $response): void
    {
        ExceptionDispatcher::throwException($response);
    }

//    public static InputStream readAsStream(CloseableHttpResponse response) throws IOException {
//        return response.getEntity().getContent();
//    }

    /**
     * @throws Throwable
     */
    private function handleServerDown(
          string $url,
          ServerNode $chosenNode,
          ?int $nodeIndex,
          RavenCommand $command,
          HttpRequestInterface $request,
          ?HttpResponseInterface $response,
          ?Throwable $e,
          ?SessionInfo $sessionInfo,
          bool $shouldRetry
    ): bool {
        $failedNodes = $command->getFailedNodes() ?? new DSMap();
        $command->setFailedNodes($failedNodes);

        $exception = self::readExceptionFromServer($request, $response, $e);

        if ($exception instanceof RavenTimeoutException && $exception->isFailImmediately()) {
            throw $exception;
        }

        $failedNodes->put($chosenNode, $exception);

        if ($nodeIndex === null) {
            //We executed request over a node not in the topology. This means no failover...
            return false;
        }

        if ($this->nodeSelector == null) {
            $this->spawnHealthChecks($chosenNode);
            return false;
        }

        // As the server is down, we discard the server version to ensure we update when it goes up.
        $chosenNode->discardServerVersion();

        $this->nodeSelector->onFailedRequest($nodeIndex);

        if ($this->shouldBroadcast($command)) {
            $command->setResult($this->broadcast($command, $sessionInfo));
            return true;
        }

        $this->spawnHealthChecks($chosenNode);

        $indexAndNode = $this->chooseNodeForRequest($command, $sessionInfo);
        $topologyEtag = $this->nodeSelector->getTopology()?->getEtag() ?? self::$INITIAL_TOPOLOGY_ETAG;

        if ($command->failoverTopologyEtag != $topologyEtag) {
            $failedNodes->clear();
            $command->failoverTopologyEtag = $topologyEtag;
        }

        if ($failedNodes->hasKey($indexAndNode->currentNode)) {
            return false;
        }

        $this->onFailedRequestInvoke($url, $e, $response, $request);

        $this->executeOnNode($indexAndNode->currentIndex, $indexAndNode->currentNode, $command, $sessionInfo, $shouldRetry);

        return true;
    }

    private function executeOnNode(?int $nodeIndex, ServerNode $node, RavenCommand $command, ?SessionInfo $sessionInfo, bool $shouldRetry): void
    {
        $options = new ExecuteOptions();
        $options->setNodeIndex($nodeIndex);
        $options->setChosenNode($node);
        $options->setShouldRetry($shouldRetry);

        $this->executeOnSpecificNode($command, $sessionInfo, $options);
    }

    private function markFailedWithNode(RavenCommand $command, ServerNode $chosenNode, ?int $nodeIndex, Throwable $exception): void
    {
        if ($nodeIndex !== null) {
            $this->nodeSelector->onFailedRequest($nodeIndex);
        }

        if ($command->getFailedNodes() == null) {
            $command->setFailedNodes(new DSMap());
        }

        if (!$command->isFailedWithNode($chosenNode)) {
            $command->getFailedNodes()->put($chosenNode, $exception);
        }
    }

    private function shouldBroadcast(RavenCommand $command): bool
    {
        if (!$command instanceof BroadcastInterface) {
            return false;
        }

        $topologyNodes = $this->getTopologyNodes();

        return $topologyNodes != null && count($topologyNodes) >= 2;
    }

    // PHP cannot send in parallel: nodes are tried one by one, not yet failed nodes first, first success wins
    private function broadcast(RavenCommand $command, ?SessionInfo $sessionInfo): mixed
    {
        if (!$command instanceof BroadcastInterface) {
            throw new IllegalStateException("You can broadcast only commands that implement 'BroadcastInterface'.");
        }

        $previouslyFailedNodes = $command->getFailedNodes() ?? new DSMap();
        $command->setFailedNodes(new DSMap());

        $nodes = $this->nodeSelector->getTopology()->getNodes()->getArrayCopy();
        uasort($nodes, fn (ServerNode $a, ServerNode $b) => $previouslyFailedNodes->hasKey($a) <=> $previouslyFailedNodes->hasKey($b));

        foreach ($nodes as $index => $node) {
            /** @var RavenCommand $broadcastCommand */
            $broadcastCommand = $command->prepareToBroadcast($this->conventions);
            $broadcastCommand->setTimeout($this->secondBroadcastAttemptTimeout);

            try {
                $this->executeOnNode(null, $node, $broadcastCommand, $sessionInfo, false);
            } catch (Throwable $e) {
                $command->getFailedNodes()->put($node, $e);
                $this->nodeSelector->onFailedRequest($index);
                $this->spawnHealthChecks($node);
                continue;
            }

            $this->nodeSelector->restoreNodeIndex($node);
            foreach ($previouslyFailedNodes as $failedNode => $exception) {
                $this->spawnHealthChecks($failedNode);
            }
            return $broadcastCommand->getResult();
        }

        $errors = [];
        foreach ($command->getFailedNodes() as $node => $exception) {
            $errors[] = (new UnsuccessfulRequestException($node->getUrl(), $exception))->getMessage();
        }

        throw new AllTopologyNodesDownException("Broadcasting " . get_class($command) . " failed: " . implode(", ", $errors));
    }

    public function handleServerNotResponsive(string $url, ServerNode $chosenNode, int $nodeIndex, Throwable $e): ServerNode
    {
        $this->spawnHealthChecks($chosenNode);
        $this->nodeSelector?->onFailedRequest($nodeIndex);
        $preferredNode = $this->getPreferredNode()->currentNode;

        if ($this->disableTopologyUpdates) {
            $this->performHealthCheck($chosenNode, $nodeIndex);
        } else {
            $updateParameters = new UpdateTopologyParameters($preferredNode);
            $updateParameters->setTimeoutInMs(0);
            $updateParameters->setForceUpdate(true);
            $updateParameters->setDebugTag("handle-server-not-responsive");
            $this->updateTopologyAsync($updateParameters);
        }

        $this->onFailedRequestInvoke($url, $e);

        return $preferredNode;
    }
//
//    private void spawnHealthChecks(ServerNode chosenNode, int nodeIndex) {
//        if (_nodeSelector != null && _nodeSelector.getTopology().getNodes().size() < 2) {
//            return;
//        }
//
//        NodeStatus nodeStatus = new NodeStatus(this, nodeIndex, chosenNode);
//
//        if (_failedNodesTimers.putIfAbsent(chosenNode, nodeStatus) == null) {
//            nodeStatus.startTimer();
//        }
//    }
//
//    private void checkNodeStatusCallback(NodeStatus nodeStatus) {
//        List<ServerNode> copy = getTopologyNodes();
//
//        if (nodeStatus.nodeIndex >= copy.size()) {
//            return; // topology index changed / removed
//        }
//
//        ServerNode serverNode = copy.get(nodeStatus.nodeIndex);
//        if (serverNode != nodeStatus.node) {
//            return;  // topology changed, nothing to check
//        }
//
//        try {
//            NodeStatus status;
//
//            try {
//                performHealthCheck(serverNode, nodeStatus.nodeIndex);
//            } catch (Exception e) {
//                if (logger.isInfoEnabled()) {
//                    logger.info(serverNode.getClusterTag() + " is still down", e);
//                }
//
//                status = _failedNodesTimers.get(nodeStatus.node);
//                if (status != null) {
//                    status.updateTimer();
//                }
//
//                return; // will wait for the next timer call
//            }
//
//            status = _failedNodesTimers.get(nodeStatus.node);
//            if (status != null) {
//                _failedNodesTimers.remove(nodeStatus.node);
//                status.close();
//            }
//
//            if (_nodeSelector != null) {
//                _nodeSelector.restoreNodeIndex(nodeStatus.nodeIndex);
//            }
//
//        } catch (Exception e) {
//            if (logger.isInfoEnabled()) {
//                logger.info("Failed to check node topology, will ignore this node until next topology update", e);
//            }
//        }
//    }
//
//    protected void performHealthCheck(ServerNode serverNode, int nodeIndex) {
//        try {
//            if (!_useOldFailureCheckOperation.contains(serverNode.getUrl())) {
//                execute(serverNode, nodeIndex, failureCheckOperation.getCommand(conventions), false, null);
//            } else {
//                executeOldHealthCheck(serverNode, nodeIndex);
//            }
//        } catch (Exception e) {
//            if (e.getMessage().contains("RouteNotFoundException")) {
//                _useOldFailureCheckOperation.add(serverNode.getUrl());
//                executeOldHealthCheck(serverNode, nodeIndex);
//                return;
//            }
//
//            throw ExceptionsUtils.unwrapException(e);
//        }
//    }
//
//    private void executeOldHealthCheck(ServerNode serverNode, int nodeIndex) {
//        execute(serverNode, nodeIndex, backwardCompatibilityFailureCheckOperation.getCommand(conventions), false, null);
//    }

    private static function readExceptionFromServer(
        HttpRequestInterface $request,
        ?HttpResponseInterface $response,
        ?Throwable $e
    ): Exception {

        if ($response != null) {

            $responseJson = '';
            try {
                $responseJson = $response->getContent();
                $exceptionScheme = JsonExtensions::getDefaultMapper()->deserialize($responseJson, ExceptionSchema::class, 'json');
                return ExceptionDispatcher::get($exceptionScheme, $response->getStatusCode(), $e);
            } catch (Exception $exception) {
                $exceptionScheme = new ExceptionSchema();
                $exceptionScheme->setUrl($request->getUrl());
                $exceptionScheme->setMessage("Get unrecognized response from the server");
                $exceptionScheme->setError($responseJson);
                $exceptionScheme->setType("Unparsable Server Response");

                return ExceptionDispatcher::get($exceptionScheme, $response->getStatusCode(), $exception);
            }
        }

        // this would be connections that didn't have response, such as "couldn't connect to remote server"
        $exceptionScheme = new ExceptionSchema();
        $exceptionScheme->setUrl($request->getUrl());
        $exceptionScheme->setMessage($e->getMessage());
//        $exceptionScheme->setError("An exception occurred while contacting " . $request->getUrl() . "." . PHP_EOL . $e->getTraceAsString());
        $exceptionScheme->setError("An exception occurred while contacting " . $request->getUrl() . "." . PHP_EOL . self::exceptionToString($e));
        $exceptionScheme->setType(get_class($e));

        return ExceptionDispatcher::get($exceptionScheme, HttpStatusCode::SERVICE_UNAVAILABLE, $e);
    }

    private static function exceptionToString(Throwable $e): string
    {
        $s = get_class($e);
        $message = $e->getMessage();
        return !empty($message) ? $s . ': ' . $message : $s;
    }

    protected ?Closure $_firstTopologyUpdate = null;
    protected ?UrlArray $lastKnownUrls = null;
    protected bool $disposed = false;

    public function close(): void
    {
        if ($this->disposed) {
            return;
        }

        $this->disposed = true;
        $this->updateTopologyTimer?->close();
        $this->disposeAllFailedNodesTimers();
        $this->nodeSelector?->close();
//        cache.close();
//
//        if (_updateTopologyTimer != null) {
//            _updateTopologyTimer.close();
//        }
//
//        disposeAllFailedNodesTimers();
    }

//    private CloseableHttpClient createClient() {
//        HttpClientBuilder httpClientBuilder = HttpClients
//                .custom()
//                .setMaxConnPerRoute(30)
//                .setMaxConnTotal(40)
//                .setDefaultRequestConfig(
//                        RequestConfig.custom()
//                                .setConnectionRequestTimeout(3000)
//                                .build()
//                );
//
//        if (conventions.hasExplicitlySetCompressionUsage() && !conventions.isUseCompression()) {
//            httpClientBuilder.disableContentCompression();
//        }
//
//        httpClientBuilder
//                .setRetryHandler(new StandardHttpRequestRetryHandler(0, false))
//                .setDefaultSocketConfig(SocketConfig.custom().setTcpNoDelay(true).build());
//
//        if (certificate != null) {
//            try {
//                httpClientBuilder.setSSLHostnameVerifier((s, sslSession) -> {
//                    // Here we are explicitly ignoring trust issues in the case of ClusterRequestExecutor.
//                    // this is because we don't actually require trust, we just use the certificate
//                    // as a way to authenticate. Either we encounter the same server certificate which we already
//                    // trust, or the admin is going to tell us which specific certs we can trust.
//                    return true;
//                });
//
//                httpClientBuilder.setSSLContext(createSSLContext());
//            } catch ( Exception e) {
//                throw new IllegalStateException("Unable to configure ssl context: " + e.getMessage(), e);
//            }
//        }
//
//        if (configureHttpClient != null) {
//            configureHttpClient.accept(httpClientBuilder);
//        }
//
//        return httpClientBuilder.build();
//    }
//
//    public SSLContext createSSLContext() throws UnrecoverableKeyException, NoSuchAlgorithmException, KeyStoreException, KeyManagementException {
//        SSLContextBuilder sslContextBuilder = SSLContexts.custom()
//                .loadKeyMaterial(certificate, keyPassword);
//
//        if (this.trustStore != null) {
//            sslContextBuilder.loadTrustMaterial(trustStore, null);
//        }
//
//        return sslContextBuilder.build();
//    }
//
//    public static class NodeStatus implements CleanCloseable {
//
//        private Duration _timerPeriod;
//        private final RequestExecutor _requestExecutor;
//        public final int nodeIndex;
//        public final ServerNode node;
//        private Timer _timer;
//
//        public NodeStatus(RequestExecutor requestExecutor, int nodeIndex, ServerNode node) {
//            _requestExecutor = requestExecutor;
//            this.nodeIndex = nodeIndex;
//            this.node = node;
//            _timerPeriod = Duration.ofMillis(100);
//        }
//
//        private Duration nextTimerPeriod() {
//            if (_timerPeriod.compareTo(Duration.ofSeconds(5)) >= 0) {
//                return Duration.ofSeconds(5);
//            }
//
//            _timerPeriod = _timerPeriod.plus(Duration.ofMillis(100));
//
//            return _timerPeriod;
//        }
//
//        public void startTimer() {
//            _timer = new Timer(this::timerCallback, _timerPeriod, _requestExecutor._executorService);
//        }
//
//        private void timerCallback() {
//            if (_requestExecutor._disposed) {
//                close();
//                return;
//            }
//
//            _requestExecutor.checkNodeStatusCallback(this);
//        }
//
//        public void updateTimer() {
//            _timer.change(nextTimerPeriod());
//        }
//
//        @Override
//        public void close() {
//            _timer.close();
//        }
//    }
//
    public function getRequestedNode(string $nodeTag): CurrentIndexAndNode
    {
        $this->ensureNodeSelector();

        return $this->nodeSelector->getRequestedNode($nodeTag);
    }
//
//   public CurrentIndexAndNode getRequestedNode(String nodeTag, boolean throwIfContainsFailures) {
//        CurrentIndexAndNode currentIndexAndNode = getRequestedNode(nodeTag);
//
//        if (throwIfContainsFailures && !_nodeSelector.nodeIsAvailable(currentIndexAndNode.currentIndex)) {
//            throw new RequestedNodeUnavailableException("Requested node " + nodeTag + " currently unavailable, please try again later.");
//        }
//
//        return currentIndexAndNode;
//    }


    public function setClock(Closure $clock): void
    {
        $this->clock = $clock;
        $this->updateTopologyTimer?->change(self::UPDATE_TOPOLOGY_PERIOD_IN_MS, self::UPDATE_TOPOLOGY_PERIOD_IN_MS);
    }

    protected function timerClock(): Closure
    {
        return fn(): float => ($this->clock)();
    }

    private function runDueTimers(): void
    {
        if ($this->runningDueTimers || $this->disposed) {
            return;
        }

        $this->runningDueTimers = true;
        try {
            $this->updateTopologyTimer?->runIfDue();
            foreach ($this->failedNodesTimers as $timer) {
                $timer->runIfDue();
            }
            $this->nodeSelector?->runDueTimers();
        } finally {
            $this->runningDueTimers = false;
        }
    }

    private function initializeUpdateTopologyTimer(): void
    {
        $this->updateTopologyTimer ??= new Timer(
            fn() => $this->updateTopologyCallback(),
            self::UPDATE_TOPOLOGY_PERIOD_IN_MS,
            self::UPDATE_TOPOLOGY_PERIOD_IN_MS,
            $this->timerClock()
        );
    }

    private function updateTopologyCallback(): void
    {
        $topology = $this->nodeSelector?->getTopology();
        if ($topology == null) {
            return;
        }

        foreach ($topology->getNodes() as $serverNode) {
            if (!$serverNode->getServerRole()->isMember()) {
                continue;
            }

            try {
                $parameters = new UpdateTopologyParameters($serverNode);
                $parameters->setTimeoutInMs(0);
                $parameters->setDebugTag("timer-callback-node-" . $serverNode->getClusterTag());
                $this->updateTopologyAsync($parameters);
            } catch (Throwable) {
            }
        }
    }

    private static function failedNodeKey(ServerNode $node): string
    {
        return $node->getUrl() . '|' . $node->getDatabase();
    }

    private function spawnHealthChecks(ServerNode $chosenNode): void
    {
        if ($this->nodeSelector != null && count($this->nodeSelector->getTopology()->getNodes()) < 2) {
            return;
        }

        $key = self::failedNodeKey($chosenNode);
        if (array_key_exists($key, $this->failedNodesTimers)) {
            return;
        }

        $period = self::FAILED_NODE_INITIAL_CHECK_IN_MS;
        $timer = null;
        $timer = new Timer(function () use ($chosenNode, &$period, &$timer) {
            if (!$this->checkNodeStatus($chosenNode)) {
                $period = min($period + self::FAILED_NODE_INITIAL_CHECK_IN_MS, self::FAILED_NODE_MAX_CHECK_IN_MS);
                $timer->change($period);
            }
        }, $period, null, $this->timerClock());

        $this->failedNodesTimers[$key] = $timer;
    }

    private function checkNodeStatus(ServerNode $failedNode): bool
    {
        if ($this->nodeSelector == null) {
            return false;
        }

        $key = self::failedNodeKey($failedNode);

        try {
            $indexAndNode = $this->nodeSelector->getRequestedNode($failedNode->getClusterTag() ?? '');
        } catch (DatabaseDoesNotExistException|RequestedNodeUnavailableException) {
            $this->removeFailedNodeTimer($key);
            return true;
        }

        try {
            $this->performHealthCheck($indexAndNode->currentNode, $indexAndNode->currentIndex);
        } catch (Throwable) {
            return false;
        }

        $this->removeFailedNodeTimer($key);
        $this->nodeSelector->restoreNodeIndex($indexAndNode->currentNode);
        return true;
    }

    private function removeFailedNodeTimer(string $key): void
    {
        if (array_key_exists($key, $this->failedNodesTimers)) {
            $this->failedNodesTimers[$key]->close();
            unset($this->failedNodesTimers[$key]);
        }
    }

    protected function disposeAllFailedNodesTimers(): void
    {
        foreach ($this->failedNodesTimers as $timer) {
            $timer->close();
        }
        $this->failedNodesTimers = [];
    }

    protected function performHealthCheck(ServerNode $serverNode, int $nodeIndex): void
    {
        $this->executeHealthCheckCommand(new DatabaseHealthCheckCommand(), $serverNode, $nodeIndex);
    }

    protected function executeHealthCheckCommand(RavenCommand $command, ServerNode $serverNode, int $nodeIndex): void
    {
        $options = new ExecuteOptions();
        $options->setChosenNode($serverNode);
        $options->setNodeIndex($nodeIndex);
        $options->setShouldRetry(false);
        $this->execute($command, null, $options);
    }

    public function inSpeedTestPhase(): bool
    {
        return $this->nodeSelector?->inSpeedTestPhase() ?? false;
    }

    private function shouldExecuteOnAll(ServerNode $chosenNode, RavenCommand $command): bool
    {
        return $this->conventions->getReadBalanceBehavior()->isFastestNode()
            && $this->nodeSelector != null
            && $this->nodeSelector->inSpeedTestPhase()
            && count($this->nodeSelector->getTopology()->getNodes()) > 1
            && $command->isReadRequest()
            && $command->getResponseType()->isObject()
            && !($command instanceof BroadcastInterface);
    }

    // shortcut: nodes are timed one after another instead of raced concurrently, upgrade if the HTTP layer gains concurrent sends
    private function executeOnAllToFigureOutTheFastest(ServerNode $chosenNode, RavenCommand $command, HttpRequestInterface $preferredRequest): HttpResponseInterface
    {
        $nodes = $this->nodeSelector->getTopology()->getNodes();
        $preferredResponse = null;
        $preferredException = null;
        $fastestIndex = null;
        $fastestDuration = INF;

        foreach ($nodes as $index => $node) {
            $isPreferred = $node->getClusterTag() == $chosenNode->getClusterTag();
            if (!$isPreferred && !$this->nodeSelector->nodeIsAvailable($index)) {
                continue;
            }

            $start = ($this->clock)();
            try {
                if ($isPreferred) {
                    $response = $command->send($this->getHttpClient(), $preferredRequest);
                } else {
                    $this->numberOfServerRequests->incrementAndGet();
                    $request = $this->createRequest($node, $command);
                    $request->setOptions(array_merge($request->getOptions(), array_intersect_key($preferredRequest->getOptions(), ['timeout' => true])));
                    $this->setRequestHeaders(null, null, $request);
                    $response = $command->send($this->getHttpClient(), $request);
                }
            } catch (Throwable $e) {
                if ($isPreferred) {
                    $preferredException = $e;
                }
                continue;
            }

            $duration = ($this->clock)() - $start;
            if ($duration < $fastestDuration) {
                $fastestDuration = $duration;
                $fastestIndex = $index;
            }
            if ($isPreferred) {
                $preferredResponse = $response;
            }
        }

        if ($fastestIndex !== null) {
            $this->nodeSelector->recordFastest($fastestIndex, $nodes[$fastestIndex]);
        }

        if ($preferredException !== null) {
            throw $preferredException;
        }

        return $preferredResponse ?? $command->send($this->getHttpClient(), $preferredRequest);
    }

    public function getPreferredNode(): CurrentIndexAndNode
    {
        $this->ensureNodeSelector();

        return $this->nodeSelector->getPreferredNode();
    }

    public function getNodeBySessionId(int $sessionId): CurrentIndexAndNode
    {
        $this->ensureNodeSelector();

        return $this->nodeSelector->getNodeBySessionId($sessionId);
    }

    public function getFastestNode(): CurrentIndexAndNode
    {
        $this->ensureNodeSelector();

        return $this->nodeSelector->getFastestNode();
    }

    private function ensureNodeSelector(): void
    {
        if (!$this->disableTopologyUpdates) {
//            $this->waitForTopologyUpdate($this->firstTopologyUpdate);
        }

        if ($this->nodeSelector == null) {
            $topology = new Topology();

            $topology->setNodes($this->getTopologyNodes());
            $topology->setEtag($this->topologyEtag);

            $this->nodeSelector = new NodeSelector($topology, $this->timerClock());
        }
    }

    protected function onTopologyUpdatedInvoke(Topology $newTopology, ?string $reason): void
    {
        EventHelper::invoke($this->onTopologyUpdated, $this, new TopologyUpdatedEventArgs($newTopology, $reason));
    }

//    public static class IndexAndResponse {
//        public final int index;
//        public final CloseableHttpResponse response;
//
//        public IndexAndResponse(int index, CloseableHttpResponse response) {
//            this.index = index;
//            this.response = response;
//        }
//    }
}
