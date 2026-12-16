<?php

namespace RavenDB\Documents\Smuggler;

use Symfony\Component\Serializer\Attribute\SerializedName;

class DatabaseRecordProgress extends Counts
{
    #[SerializedName('SortersUpdated')]
    private ?bool $sortersUpdated = null;
    #[SerializedName('AnalyzersUpdated')]
    private ?bool $analyzersUpdated = null;
    #[SerializedName('SinkPullReplicationsUpdated')]
    private ?bool $sinkPullReplicationsUpdated = null;
    #[SerializedName('HubPullReplicationsUpdated')]
    private ?bool $hubPullReplicationsUpdated = null;
    #[SerializedName('RavenEtlsUpdated')]
    private ?bool $ravenEtlsUpdated = null;
    #[SerializedName('SqlEtlsUpdated')]
    private ?bool $sqlEtlsUpdated = null;
    #[SerializedName('SnowflakeEtlsUpdated')]
    private ?bool $snowflakeEtlsUpdated = null;
    #[SerializedName('EmbeddingsGenerationsUpdated')]
    private ?bool $embeddingsGenerationsUpdated = null;
    #[SerializedName('GenAiTasksUpdated')]
    private ?bool $genAiTasksUpdated = null;
    #[SerializedName('ExternalReplicationsUpdated')]
    private ?bool $externalReplicationsUpdated = null;
    #[SerializedName('PeriodicBackupsUpdated')]
    private ?bool $periodicBackupsUpdated = null;
    #[SerializedName('ConflictSolverConfigUpdated')]
    private ?bool $conflictSolverConfigUpdated = null;
    #[SerializedName('SchemaValidationConfigUpdated')]
    private ?bool $schemaValidationConfigUpdated = null;
    #[SerializedName('TimeSeriesConfigurationUpdated')]
    private ?bool $timeSeriesConfigurationUpdated = null;
    #[SerializedName('DocumentsCompressionConfigurationUpdated')]
    private ?bool $documentsCompressionConfigurationUpdated = null;
    #[SerializedName('RevisionsConfigurationUpdated')]
    private ?bool $revisionsConfigurationUpdated = null;
    #[SerializedName('ExpirationConfigurationUpdated')]
    private ?bool $expirationConfigurationUpdated = null;
    #[SerializedName('RefreshConfigurationUpdated')]
    private ?bool $refreshConfigurationUpdated = null;
    #[SerializedName('DataArchivalConfigurationUpdated')]
    private ?bool $dataArchivalConfigurationUpdated = null;
    #[SerializedName('RemoteAttachmentsConfigurationUpdated')]
    private ?bool $remoteAttachmentsConfigurationUpdated = null;
    #[SerializedName('RavenConnectionStringsUpdated')]
    private ?bool $ravenConnectionStringsUpdated = null;
    #[SerializedName('SqlConnectionStringsUpdated')]
    private ?bool $sqlConnectionStringsUpdated = null;
    #[SerializedName('SnowflakeConnectionStringsUpdated')]
    private ?bool $snowflakeConnectionStringsUpdated = null;
    #[SerializedName('AiConnectionStringsUpdated')]
    private ?bool $aiConnectionStringsUpdated = null;
    #[SerializedName('AiAgentsUpdated')]
    private ?bool $aiAgentsUpdated = null;
    #[SerializedName('ClientConfigurationUpdated')]
    private ?bool $clientConfigurationUpdated = null;
    #[SerializedName('UnusedDatabaseIdsUpdated')]
    private ?bool $unusedDatabaseIdsUpdated = null;
    #[SerializedName('LockModeUpdated')]
    private ?bool $lockModeUpdated = null;
    #[SerializedName('OlapEtlsUpdated')]
    private ?bool $olapEtlsUpdated = null;
    #[SerializedName('OlapConnectionStringsUpdated')]
    private ?bool $olapConnectionStringsUpdated = null;
    #[SerializedName('ElasticSearchEtlsUpdated')]
    private ?bool $elasticSearchEtlsUpdated = null;
    #[SerializedName('ElasticSearchConnectionStringsUpdated')]
    private ?bool $elasticSearchConnectionStringsUpdated = null;
    #[SerializedName('PostreSQLConfigurationUpdated')]
    private ?bool $postreSQLConfigurationUpdated = null;
    #[SerializedName('QueueEtlsUpdated')]
    private ?bool $queueEtlsUpdated = null;
    #[SerializedName('QueueConnectionStringsUpdated')]
    private ?bool $queueConnectionStringsUpdated = null;
    #[SerializedName('QueueSinksUpdated')]
    private ?bool $queueSinksUpdated = null;
    #[SerializedName('CdcSinksUpdated')]
    private ?bool $cdcSinksUpdated = null;
    #[SerializedName('IndexesHistoryUpdated')]
    private ?bool $indexesHistoryUpdated = null;

    public function isSortersUpdated(): ?bool
    {
        return $this->sortersUpdated;
    }

    public function setSortersUpdated(?bool $sortersUpdated): void
    {
        $this->sortersUpdated = $sortersUpdated;
    }

    public function isAnalyzersUpdated(): ?bool
    {
        return $this->analyzersUpdated;
    }

    public function setAnalyzersUpdated(?bool $analyzersUpdated): void
    {
        $this->analyzersUpdated = $analyzersUpdated;
    }

    public function isSinkPullReplicationsUpdated(): ?bool
    {
        return $this->sinkPullReplicationsUpdated;
    }

    public function setSinkPullReplicationsUpdated(?bool $sinkPullReplicationsUpdated): void
    {
        $this->sinkPullReplicationsUpdated = $sinkPullReplicationsUpdated;
    }

    public function isHubPullReplicationsUpdated(): ?bool
    {
        return $this->hubPullReplicationsUpdated;
    }

    public function setHubPullReplicationsUpdated(?bool $hubPullReplicationsUpdated): void
    {
        $this->hubPullReplicationsUpdated = $hubPullReplicationsUpdated;
    }

    public function isRavenEtlsUpdated(): ?bool
    {
        return $this->ravenEtlsUpdated;
    }

    public function setRavenEtlsUpdated(?bool $ravenEtlsUpdated): void
    {
        $this->ravenEtlsUpdated = $ravenEtlsUpdated;
    }

    public function isSqlEtlsUpdated(): ?bool
    {
        return $this->sqlEtlsUpdated;
    }

    public function setSqlEtlsUpdated(?bool $sqlEtlsUpdated): void
    {
        $this->sqlEtlsUpdated = $sqlEtlsUpdated;
    }

    public function isSnowflakeEtlsUpdated(): ?bool
    {
        return $this->snowflakeEtlsUpdated;
    }

    public function setSnowflakeEtlsUpdated(?bool $snowflakeEtlsUpdated): void
    {
        $this->snowflakeEtlsUpdated = $snowflakeEtlsUpdated;
    }

    public function isEmbeddingsGenerationsUpdated(): ?bool
    {
        return $this->embeddingsGenerationsUpdated;
    }

    public function setEmbeddingsGenerationsUpdated(?bool $embeddingsGenerationsUpdated): void
    {
        $this->embeddingsGenerationsUpdated = $embeddingsGenerationsUpdated;
    }

    public function isGenAiTasksUpdated(): ?bool
    {
        return $this->genAiTasksUpdated;
    }

    public function setGenAiTasksUpdated(?bool $genAiTasksUpdated): void
    {
        $this->genAiTasksUpdated = $genAiTasksUpdated;
    }

    public function isExternalReplicationsUpdated(): ?bool
    {
        return $this->externalReplicationsUpdated;
    }

    public function setExternalReplicationsUpdated(?bool $externalReplicationsUpdated): void
    {
        $this->externalReplicationsUpdated = $externalReplicationsUpdated;
    }

    public function isPeriodicBackupsUpdated(): ?bool
    {
        return $this->periodicBackupsUpdated;
    }

    public function setPeriodicBackupsUpdated(?bool $periodicBackupsUpdated): void
    {
        $this->periodicBackupsUpdated = $periodicBackupsUpdated;
    }

    public function isConflictSolverConfigUpdated(): ?bool
    {
        return $this->conflictSolverConfigUpdated;
    }

    public function setConflictSolverConfigUpdated(?bool $conflictSolverConfigUpdated): void
    {
        $this->conflictSolverConfigUpdated = $conflictSolverConfigUpdated;
    }

    public function isSchemaValidationConfigUpdated(): ?bool
    {
        return $this->schemaValidationConfigUpdated;
    }

    public function setSchemaValidationConfigUpdated(?bool $schemaValidationConfigUpdated): void
    {
        $this->schemaValidationConfigUpdated = $schemaValidationConfigUpdated;
    }

    public function isTimeSeriesConfigurationUpdated(): ?bool
    {
        return $this->timeSeriesConfigurationUpdated;
    }

    public function setTimeSeriesConfigurationUpdated(?bool $timeSeriesConfigurationUpdated): void
    {
        $this->timeSeriesConfigurationUpdated = $timeSeriesConfigurationUpdated;
    }

    public function isDocumentsCompressionConfigurationUpdated(): ?bool
    {
        return $this->documentsCompressionConfigurationUpdated;
    }

    public function setDocumentsCompressionConfigurationUpdated(?bool $documentsCompressionConfigurationUpdated): void
    {
        $this->documentsCompressionConfigurationUpdated = $documentsCompressionConfigurationUpdated;
    }

    public function isRevisionsConfigurationUpdated(): ?bool
    {
        return $this->revisionsConfigurationUpdated;
    }

    public function setRevisionsConfigurationUpdated(?bool $revisionsConfigurationUpdated): void
    {
        $this->revisionsConfigurationUpdated = $revisionsConfigurationUpdated;
    }

    public function isExpirationConfigurationUpdated(): ?bool
    {
        return $this->expirationConfigurationUpdated;
    }

    public function setExpirationConfigurationUpdated(?bool $expirationConfigurationUpdated): void
    {
        $this->expirationConfigurationUpdated = $expirationConfigurationUpdated;
    }

    public function isRefreshConfigurationUpdated(): ?bool
    {
        return $this->refreshConfigurationUpdated;
    }

    public function setRefreshConfigurationUpdated(?bool $refreshConfigurationUpdated): void
    {
        $this->refreshConfigurationUpdated = $refreshConfigurationUpdated;
    }

    public function isDataArchivalConfigurationUpdated(): ?bool
    {
        return $this->dataArchivalConfigurationUpdated;
    }

    public function setDataArchivalConfigurationUpdated(?bool $dataArchivalConfigurationUpdated): void
    {
        $this->dataArchivalConfigurationUpdated = $dataArchivalConfigurationUpdated;
    }

    public function isRemoteAttachmentsConfigurationUpdated(): ?bool
    {
        return $this->remoteAttachmentsConfigurationUpdated;
    }

    public function setRemoteAttachmentsConfigurationUpdated(?bool $remoteAttachmentsConfigurationUpdated): void
    {
        $this->remoteAttachmentsConfigurationUpdated = $remoteAttachmentsConfigurationUpdated;
    }

    public function isRavenConnectionStringsUpdated(): ?bool
    {
        return $this->ravenConnectionStringsUpdated;
    }

    public function setRavenConnectionStringsUpdated(?bool $ravenConnectionStringsUpdated): void
    {
        $this->ravenConnectionStringsUpdated = $ravenConnectionStringsUpdated;
    }

    public function isSqlConnectionStringsUpdated(): ?bool
    {
        return $this->sqlConnectionStringsUpdated;
    }

    public function setSqlConnectionStringsUpdated(?bool $sqlConnectionStringsUpdated): void
    {
        $this->sqlConnectionStringsUpdated = $sqlConnectionStringsUpdated;
    }

    public function isSnowflakeConnectionStringsUpdated(): ?bool
    {
        return $this->snowflakeConnectionStringsUpdated;
    }

    public function setSnowflakeConnectionStringsUpdated(?bool $snowflakeConnectionStringsUpdated): void
    {
        $this->snowflakeConnectionStringsUpdated = $snowflakeConnectionStringsUpdated;
    }

    public function isAiConnectionStringsUpdated(): ?bool
    {
        return $this->aiConnectionStringsUpdated;
    }

    public function setAiConnectionStringsUpdated(?bool $aiConnectionStringsUpdated): void
    {
        $this->aiConnectionStringsUpdated = $aiConnectionStringsUpdated;
    }

    public function isAiAgentsUpdated(): ?bool
    {
        return $this->aiAgentsUpdated;
    }

    public function setAiAgentsUpdated(?bool $aiAgentsUpdated): void
    {
        $this->aiAgentsUpdated = $aiAgentsUpdated;
    }

    public function isClientConfigurationUpdated(): ?bool
    {
        return $this->clientConfigurationUpdated;
    }

    public function setClientConfigurationUpdated(?bool $clientConfigurationUpdated): void
    {
        $this->clientConfigurationUpdated = $clientConfigurationUpdated;
    }

    public function isUnusedDatabaseIdsUpdated(): ?bool
    {
        return $this->unusedDatabaseIdsUpdated;
    }

    public function setUnusedDatabaseIdsUpdated(?bool $unusedDatabaseIdsUpdated): void
    {
        $this->unusedDatabaseIdsUpdated = $unusedDatabaseIdsUpdated;
    }

    public function isLockModeUpdated(): ?bool
    {
        return $this->lockModeUpdated;
    }

    public function setLockModeUpdated(?bool $lockModeUpdated): void
    {
        $this->lockModeUpdated = $lockModeUpdated;
    }

    public function isOlapEtlsUpdated(): ?bool
    {
        return $this->olapEtlsUpdated;
    }

    public function setOlapEtlsUpdated(?bool $olapEtlsUpdated): void
    {
        $this->olapEtlsUpdated = $olapEtlsUpdated;
    }

    public function isOlapConnectionStringsUpdated(): ?bool
    {
        return $this->olapConnectionStringsUpdated;
    }

    public function setOlapConnectionStringsUpdated(?bool $olapConnectionStringsUpdated): void
    {
        $this->olapConnectionStringsUpdated = $olapConnectionStringsUpdated;
    }

    public function isElasticSearchEtlsUpdated(): ?bool
    {
        return $this->elasticSearchEtlsUpdated;
    }

    public function setElasticSearchEtlsUpdated(?bool $elasticSearchEtlsUpdated): void
    {
        $this->elasticSearchEtlsUpdated = $elasticSearchEtlsUpdated;
    }

    public function isElasticSearchConnectionStringsUpdated(): ?bool
    {
        return $this->elasticSearchConnectionStringsUpdated;
    }

    public function setElasticSearchConnectionStringsUpdated(?bool $elasticSearchConnectionStringsUpdated): void
    {
        $this->elasticSearchConnectionStringsUpdated = $elasticSearchConnectionStringsUpdated;
    }

    public function isPostreSQLConfigurationUpdated(): ?bool
    {
        return $this->postreSQLConfigurationUpdated;
    }

    public function setPostreSQLConfigurationUpdated(?bool $postreSQLConfigurationUpdated): void
    {
        $this->postreSQLConfigurationUpdated = $postreSQLConfigurationUpdated;
    }

    public function isQueueEtlsUpdated(): ?bool
    {
        return $this->queueEtlsUpdated;
    }

    public function setQueueEtlsUpdated(?bool $queueEtlsUpdated): void
    {
        $this->queueEtlsUpdated = $queueEtlsUpdated;
    }

    public function isQueueConnectionStringsUpdated(): ?bool
    {
        return $this->queueConnectionStringsUpdated;
    }

    public function setQueueConnectionStringsUpdated(?bool $queueConnectionStringsUpdated): void
    {
        $this->queueConnectionStringsUpdated = $queueConnectionStringsUpdated;
    }

    public function isQueueSinksUpdated(): ?bool
    {
        return $this->queueSinksUpdated;
    }

    public function setQueueSinksUpdated(?bool $queueSinksUpdated): void
    {
        $this->queueSinksUpdated = $queueSinksUpdated;
    }

    public function isCdcSinksUpdated(): ?bool
    {
        return $this->cdcSinksUpdated;
    }

    public function setCdcSinksUpdated(?bool $cdcSinksUpdated): void
    {
        $this->cdcSinksUpdated = $cdcSinksUpdated;
    }

    public function isIndexesHistoryUpdated(): ?bool
    {
        return $this->indexesHistoryUpdated;
    }

    public function setIndexesHistoryUpdated(?bool $indexesHistoryUpdated): void
    {
        $this->indexesHistoryUpdated = $indexesHistoryUpdated;
    }
}
