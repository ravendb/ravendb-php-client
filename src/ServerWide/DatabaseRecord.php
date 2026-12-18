<?php

namespace RavenDB\ServerWide;

use RavenDB\Documents\Indexes\Analysis\AnalyzerDefinitionArray;
use RavenDB\Documents\Indexes\AutoIndexDefinitionMap;
use RavenDB\Documents\Indexes\RollingIndex;
use RavenDB\Documents\Indexes\RollingIndexArray;
use RavenDB\Documents\Operations\Configuration\ClientConfiguration;
use RavenDB\Documents\Operations\Expiration\ExpirationConfiguration;
use RavenDB\Documents\Operations\Refresh\RefreshConfiguration;
use RavenDB\Documents\Operations\Revisions\RevisionsCollectionConfiguration;
use RavenDB\Documents\Operations\Revisions\RevisionsConfiguration;
use RavenDB\Documents\Operations\TimeSeries\TimeSeriesConfiguration;
use RavenDB\Documents\Queries\Sorting\SorterDefinitionArray;
use RavenDB\ServerWide\Sharding\ShardingConfiguration;

use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

class DatabaseRecord
{
    #[SerializedName("DatabaseName")]
    private string $databaseName = '';

    #[SerializedName("Disabled")]
    private bool $disabled = false;

    #[SerializedName("Encrypted")]
    private bool $encrypted = false;
    #[SerializedName("EtagForBackup")]
    private int $etagForBackup = 0;

    #[SerializedName("DeletionInProgress")]
    private ?DeletionInProgressStatusArray $deletionInProgress = null;

    #[SerializedName("RollingIndexes")]
    private ?RollingIndexArray $rollingIndexes = null;

    #[SerializedName("DatabaseState")]
    private DatabaseStateStatus $databaseState;

    #[SerializedName("LockMode")]
    private DatabaseLockMode $lockMode;

    #[SerializedName("Topology")]
    private ?DatabaseTopology $topology = null;

    #[SerializedName("Sharding")]
    private ?ShardingConfiguration $sharding = null;

    #[SerializedName("ConflictSolverConfig")]
    private ?ConflictSolver $conflictSolverConfig = null;
    #[SerializedName("DocumentsCompression")]
    private ?DocumentsCompressionConfiguration $documentsCompression = null;

    #[SerializedName("AutoIndexes")]
    private ?AutoIndexDefinitionMap $autoIndexes =  null;
    #[SerializedName("Settings")]
    private array $settings = [];
    #[SerializedName("Revisions")]
    private ?RevisionsConfiguration $revisions = null;
    #[SerializedName("TimeSeries")]
    private ?TimeSeriesConfiguration $timeSeries = null;
    #[SerializedName("RevisionsForConflicts")]
    private ?RevisionsCollectionConfiguration $revisionsForConflicts = null;

    #[SerializedName("Sorters")]
    private ?SorterDefinitionArray $sorters = null;

    #[SerializedName("Analyzers")]
    private ?AnalyzerDefinitionArray $analyzers = null;

    #[SerializedName("Indexes")]
    private ?array $indexes = null;

    #[SerializedName("IndexesHistory")]
    private ?array $indexesHistory = null;

    #[SerializedName("Expiration")]
    private ?ExpirationConfiguration $expiration = null;

    #[SerializedName("Refresh")]
    private ?RefreshConfiguration $refresh = null;

    #[SerializedName("Client")]
    private ?ClientConfiguration $client = null;

    #[SerializedName("SchemaValidation")]
    private ?array $schemaValidation = null;

    #[SerializedName("RevisionsBin")]
    private ?array $revisionsBin = null;

    #[SerializedName("DataArchival")]
    private ?array $dataArchival = null;

    #[SerializedName("RemoteAttachments")]
    private ?array $remoteAttachments = null;

    #[SerializedName("Integrations")]
    private ?array $integrations = null;

    #[SerializedName("RavenConnectionStrings")]
    private ?array $ravenConnectionStrings = null;

    #[SerializedName("SqlConnectionStrings")]
    private ?array $sqlConnectionStrings = null;

    #[SerializedName("OlapConnectionStrings")]
    private ?array $olapConnectionStrings = null;

    #[SerializedName("ElasticSearchConnectionStrings")]
    private ?array $elasticSearchConnectionStrings = null;

    #[SerializedName("QueueConnectionStrings")]
    private ?array $queueConnectionStrings = null;

    #[SerializedName("SnowflakeConnectionStrings")]
    private ?array $snowflakeConnectionStrings = null;

    #[SerializedName("AiConnectionStrings")]
    private ?array $aiConnectionStrings = null;

    #[SerializedName("Studio")]
    private ?array $studio = null;

    #[SerializedName("PeriodicBackups")]
    private array $periodicBackups = [];

    #[SerializedName("ExternalReplications")]
    private array $externalReplications = [];

    #[SerializedName("SinkPullReplications")]
    private array $sinkPullReplications = [];

    #[SerializedName("HubPullReplications")]
    private array $hubPullReplications = [];

    #[SerializedName("AiAgents")]
    private array $aiAgents = [];

    #[SerializedName("RavenEtls")]
    private array $ravenEtls = [];

    #[SerializedName("SqlEtls")]
    private array $sqlEtls = [];

    #[SerializedName("ElasticSearchEtls")]
    private array $elasticSearchEtls = [];

    #[SerializedName("OlapEtls")]
    private array $olapEtls = [];

    #[SerializedName("QueueEtls")]
    private array $queueEtls = [];

    #[SerializedName("QueueSinks")]
    private array $queueSinks = [];

    #[SerializedName("CdcSinks")]
    private array $cdcSinks = [];

    #[SerializedName("SnowflakeEtls")]
    private array $snowflakeEtls = [];

    #[SerializedName("EmbeddingsGenerations")]
    private array $embeddingsGenerations = [];

    #[SerializedName("GenAis")]
    private array $genAis = [];

    #[SerializedName("UnusedDatabaseIds")]
    private array $unusedDatabaseIds = [];

    #[SerializedName("TruncatedClusterTransactionCommandsCount")]
    private int $truncatedClusterTransactionCommandsCount = 0;

    #[SerializedName("SupportedFeatures")]
    private ?array $supportedFeatures = null;

    public function __construct(string $databaseName = '')
    {
        $this->databaseName = $databaseName;

        $this->deletionInProgress = new DeletionInProgressStatusArray();
        $this->lockMode = DatabaseLockMode::none();
        $this->databaseState = DatabaseStateStatus::normal();

        $this->autoIndexes = new AutoIndexDefinitionMap();
    }

    public function getDatabaseName(): string
    {
        return $this->databaseName;
    }

    public function setDatabaseName(string $databaseName): void
    {
        $this->databaseName = $databaseName;
    }

    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    public function setDisabled(bool $disabled): void
    {
        $this->disabled = $disabled;
    }

    public function & getSettings(): array {
        return $this->settings;
    }

    public function setSettings(array $settings): void
    {
        $this->settings = $settings;
    }

    public function getConflictSolverConfig(): ?ConflictSolver
    {
        return $this->conflictSolverConfig;
    }

    public function setConflictSolverConfig(?ConflictSolver $conflictSolverConfig): void
    {
        $this->conflictSolverConfig = $conflictSolverConfig;
    }

    public function getDocumentsCompression(): ?DocumentsCompressionConfiguration
    {
        return $this->documentsCompression;
    }

    public function setDocumentsCompression(?DocumentsCompressionConfiguration $documentsCompression): void
    {
        $this->documentsCompression = $documentsCompression;
    }

    public function isEncrypted(): bool
    {
        return $this->encrypted;
    }

    public function setEncrypted(bool $encrypted): void
    {
        $this->encrypted = $encrypted;
    }

    public function getEtagForBackup(): int
    {
        return $this->etagForBackup;
    }

    public function setEtagForBackup(int $etagForBackup): void
    {
        $this->etagForBackup = $etagForBackup;
    }

    public function getDeletionInProgress(): ?DeletionInProgressStatusArray
    {
        return $this->deletionInProgress;
    }

    public function addDeletionInProgress(string $key, DeletionInProgressStatus $status): void
    {
        $this->deletionInProgress[$key] = $status;
    }

    /**
     * @param DeletionInProgressStatusArray|null|array $deletionInProgress
     */
    public function setDeletionInProgress($deletionInProgress): void
    {
        if (is_array($deletionInProgress)) {
            $deletionInProgress = DeletionInProgressStatusArray::fromArray($deletionInProgress);
        }
        $this->deletionInProgress = $deletionInProgress;
    }

    public function getRollingIndexes(): ?RollingIndexArray
    {
        return $this->rollingIndexes;
    }

    /**
     * @param RollingIndexArray|array|null $rollingIndexes
     */
    public function setRollingIndexes($rollingIndexes): void
    {
        if (is_array($rollingIndexes)) {
            $rollingIndexes = RollingIndexArray::fromArray($rollingIndexes);
        }
        $this->rollingIndexes = $rollingIndexes;
    }

    public function addRollingIndex(string $key, RollingIndex $rollingIndex): void
    {
        $this->rollingIndexes[$key] = $rollingIndex;
    }

    public function getTopology(): ?DatabaseTopology
    {
        return $this->topology;
    }

    public function setTopology(?DatabaseTopology $topology): void
    {
        $this->topology = $topology;
    }

    public function getSharding(): ?ShardingConfiguration
    {
        return $this->sharding;
    }

    public function setSharding(?ShardingConfiguration $sharding): void
    {
        $this->sharding = $sharding;
    }

    #[Ignore]
    public function isSharded(): bool
    {
        return count($this->sharding?->getShards() ?? []) > 0;
    }

    public function getAutoIndexes(): ?AutoIndexDefinitionMap
    {
        return $this->autoIndexes;
    }

    public function setAutoIndexes(?AutoIndexDefinitionMap $autoIndexes): void
    {
        $this->autoIndexes = $autoIndexes;
    }

    public function getRevisions(): ?RevisionsConfiguration
    {
        return $this->revisions;
    }

    public function setRevisions(?RevisionsConfiguration $revisions): void {
        $this->revisions = $revisions;
    }

    public function getTimeSeries(): ?TimeSeriesConfiguration
    {
        return $this->timeSeries;
    }

    public function setTimeSeries(?TimeSeriesConfiguration $timeSeries): void
    {
        $this->timeSeries = $timeSeries;
    }

    public function getDatabaseState(): DatabaseStateStatus
    {
        return $this->databaseState;
    }

    public function setDatabaseState(DatabaseStateStatus $databaseState): void
    {
        $this->databaseState = $databaseState;
    }

    public function getLockMode(): DatabaseLockMode
    {
        return $this->lockMode;
    }

    public function setLockMode(DatabaseLockMode $lockMode): void
    {
        $this->lockMode = $lockMode;
    }

    public function getRevisionsForConflicts(): ?RevisionsCollectionConfiguration {
        return $this->revisionsForConflicts;
    }

    public function setRevisionsForConflicts(?RevisionsCollectionConfiguration $revisionsForConflicts): void {
        $this->revisionsForConflicts = $revisionsForConflicts;
    }

    public function getSorters(): ?SorterDefinitionArray
    {
        return $this->sorters;
    }

    public function setSorters(?SorterDefinitionArray $sorters): void
    {
        $this->sorters = $sorters;
    }

    public function getAnalyzers(): ?AnalyzerDefinitionArray
    {
        return $this->analyzers;
    }

    public function setAnalyzers(?AnalyzerDefinitionArray $analyzers): void
    {
        $this->analyzers = $analyzers;
    }

    public function getIndexes(): ?array
    {
        return $this->indexes;
    }

    public function setIndexes(?array $indexes): void
    {
        $this->indexes = $indexes ?: null;
    }

    public function getIndexesHistory(): ?array
    {
        return $this->indexesHistory;
    }

    public function setIndexesHistory(?array $indexesHistory): void
    {
        $this->indexesHistory = $indexesHistory ?: null;
    }

    public function getExpiration(): ?ExpirationConfiguration
    {
        return $this->expiration;
    }

    public function setExpiration(?ExpirationConfiguration $expiration): void
    {
        $this->expiration = $expiration;
    }

    public function getRefresh(): ?RefreshConfiguration
    {
        return $this->refresh;
    }

    public function setRefresh(?RefreshConfiguration $refresh): void
    {
        $this->refresh = $refresh;
    }

    public function getClient(): ?ClientConfiguration
    {
        return $this->client;
    }

    public function setClient(?ClientConfiguration $client): void
    {
        $this->client = $client;
    }

    public function getSchemaValidation(): ?array
    {
        return $this->schemaValidation;
    }

    public function setSchemaValidation(?array $schemaValidation): void
    {
        $this->schemaValidation = $schemaValidation ?: null;
    }

    public function getRevisionsBin(): ?array
    {
        return $this->revisionsBin;
    }

    public function setRevisionsBin(?array $revisionsBin): void
    {
        $this->revisionsBin = $revisionsBin ?: null;
    }

    public function getDataArchival(): ?array
    {
        return $this->dataArchival;
    }

    public function setDataArchival(?array $dataArchival): void
    {
        $this->dataArchival = $dataArchival ?: null;
    }

    public function getRemoteAttachments(): ?array
    {
        return $this->remoteAttachments;
    }

    public function setRemoteAttachments(?array $remoteAttachments): void
    {
        $this->remoteAttachments = $remoteAttachments ?: null;
    }

    public function getIntegrations(): ?array
    {
        return $this->integrations;
    }

    public function setIntegrations(?array $integrations): void
    {
        $this->integrations = $integrations ?: null;
    }

    public function getRavenConnectionStrings(): ?array
    {
        return $this->ravenConnectionStrings;
    }

    public function setRavenConnectionStrings(?array $ravenConnectionStrings): void
    {
        $this->ravenConnectionStrings = $ravenConnectionStrings ?: null;
    }

    public function getSqlConnectionStrings(): ?array
    {
        return $this->sqlConnectionStrings;
    }

    public function setSqlConnectionStrings(?array $sqlConnectionStrings): void
    {
        $this->sqlConnectionStrings = $sqlConnectionStrings ?: null;
    }

    public function getOlapConnectionStrings(): ?array
    {
        return $this->olapConnectionStrings;
    }

    public function setOlapConnectionStrings(?array $olapConnectionStrings): void
    {
        $this->olapConnectionStrings = $olapConnectionStrings ?: null;
    }

    public function getElasticSearchConnectionStrings(): ?array
    {
        return $this->elasticSearchConnectionStrings;
    }

    public function setElasticSearchConnectionStrings(?array $elasticSearchConnectionStrings): void
    {
        $this->elasticSearchConnectionStrings = $elasticSearchConnectionStrings ?: null;
    }

    public function getQueueConnectionStrings(): ?array
    {
        return $this->queueConnectionStrings;
    }

    public function setQueueConnectionStrings(?array $queueConnectionStrings): void
    {
        $this->queueConnectionStrings = $queueConnectionStrings ?: null;
    }

    public function getSnowflakeConnectionStrings(): ?array
    {
        return $this->snowflakeConnectionStrings;
    }

    public function setSnowflakeConnectionStrings(?array $snowflakeConnectionStrings): void
    {
        $this->snowflakeConnectionStrings = $snowflakeConnectionStrings ?: null;
    }

    public function getAiConnectionStrings(): ?array
    {
        return $this->aiConnectionStrings;
    }

    public function setAiConnectionStrings(?array $aiConnectionStrings): void
    {
        $this->aiConnectionStrings = $aiConnectionStrings ?: null;
    }

    public function getStudio(): ?array
    {
        return $this->studio;
    }

    public function setStudio(?array $studio): void
    {
        $this->studio = $studio ?: null;
    }

    public function getPeriodicBackups(): array
    {
        return $this->periodicBackups;
    }

    public function setPeriodicBackups(?array $periodicBackups): void
    {
        $this->periodicBackups = $periodicBackups ?? [];
    }

    public function getExternalReplications(): array
    {
        return $this->externalReplications;
    }

    public function setExternalReplications(?array $externalReplications): void
    {
        $this->externalReplications = $externalReplications ?? [];
    }

    public function getSinkPullReplications(): array
    {
        return $this->sinkPullReplications;
    }

    public function setSinkPullReplications(?array $sinkPullReplications): void
    {
        $this->sinkPullReplications = $sinkPullReplications ?? [];
    }

    public function getHubPullReplications(): array
    {
        return $this->hubPullReplications;
    }

    public function setHubPullReplications(?array $hubPullReplications): void
    {
        $this->hubPullReplications = $hubPullReplications ?? [];
    }

    public function getAiAgents(): array
    {
        return $this->aiAgents;
    }

    public function setAiAgents(?array $aiAgents): void
    {
        $this->aiAgents = $aiAgents ?? [];
    }

    public function getRavenEtls(): array
    {
        return $this->ravenEtls;
    }

    public function setRavenEtls(?array $ravenEtls): void
    {
        $this->ravenEtls = $ravenEtls ?? [];
    }

    public function getSqlEtls(): array
    {
        return $this->sqlEtls;
    }

    public function setSqlEtls(?array $sqlEtls): void
    {
        $this->sqlEtls = $sqlEtls ?? [];
    }

    public function getElasticSearchEtls(): array
    {
        return $this->elasticSearchEtls;
    }

    public function setElasticSearchEtls(?array $elasticSearchEtls): void
    {
        $this->elasticSearchEtls = $elasticSearchEtls ?? [];
    }

    public function getOlapEtls(): array
    {
        return $this->olapEtls;
    }

    public function setOlapEtls(?array $olapEtls): void
    {
        $this->olapEtls = $olapEtls ?? [];
    }

    public function getQueueEtls(): array
    {
        return $this->queueEtls;
    }

    public function setQueueEtls(?array $queueEtls): void
    {
        $this->queueEtls = $queueEtls ?? [];
    }

    public function getQueueSinks(): array
    {
        return $this->queueSinks;
    }

    public function setQueueSinks(?array $queueSinks): void
    {
        $this->queueSinks = $queueSinks ?? [];
    }

    public function getCdcSinks(): array
    {
        return $this->cdcSinks;
    }

    public function setCdcSinks(?array $cdcSinks): void
    {
        $this->cdcSinks = $cdcSinks ?? [];
    }

    public function getSnowflakeEtls(): array
    {
        return $this->snowflakeEtls;
    }

    public function setSnowflakeEtls(?array $snowflakeEtls): void
    {
        $this->snowflakeEtls = $snowflakeEtls ?? [];
    }

    public function getEmbeddingsGenerations(): array
    {
        return $this->embeddingsGenerations;
    }

    public function setEmbeddingsGenerations(?array $embeddingsGenerations): void
    {
        $this->embeddingsGenerations = $embeddingsGenerations ?? [];
    }

    public function getGenAis(): array
    {
        return $this->genAis;
    }

    public function setGenAis(?array $genAis): void
    {
        $this->genAis = $genAis ?? [];
    }

    public function getUnusedDatabaseIds(): array
    {
        return $this->unusedDatabaseIds;
    }

    public function setUnusedDatabaseIds(?array $unusedDatabaseIds): void
    {
        $this->unusedDatabaseIds = $unusedDatabaseIds ?? [];
    }

    public function getTruncatedClusterTransactionCommandsCount(): int
    {
        return $this->truncatedClusterTransactionCommandsCount;
    }

    public function setTruncatedClusterTransactionCommandsCount(int $truncatedClusterTransactionCommandsCount): void
    {
        $this->truncatedClusterTransactionCommandsCount = $truncatedClusterTransactionCommandsCount;
    }

    public function getSupportedFeatures(): ?array
    {
        return $this->supportedFeatures;
    }

    public function setSupportedFeatures(?array $supportedFeatures): void
    {
        $this->supportedFeatures = $supportedFeatures;
    }

    #[Ignore]
    public function getIndexesCount(): int
    {
        return count($this->indexes ?? []) + count($this->autoIndexes ?? []);
    }
}
