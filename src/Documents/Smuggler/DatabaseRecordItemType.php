<?php

namespace RavenDB\Documents\Smuggler;

use RavenDB\Type\ValueObjectInterface;

class DatabaseRecordItemType implements ValueObjectInterface
{
    private const NONE = 'None';
    private const CONFLICT_SOLVER_CONFIG = 'ConflictSolverConfig';
    private const SETTINGS = 'Settings';
    private const REVISIONS = 'Revisions';
    private const EXPIRATION = 'Expiration';
    private const PERIODIC_BACKUPS = 'PeriodicBackups';
    private const EXTERNAL_REPLICATIONS = 'ExternalReplications';
    private const RAVEN_CONNECTION_STRINGS = 'RavenConnectionStrings';
    private const SQL_CONNECTION_STRINGS = 'SqlConnectionStrings';
    private const RAVEN_ETLS = 'RavenEtls';
    private const SQL_ETLS = 'SqlEtls';
    private const CLIENT = 'Client';
    private const SORTERS = 'Sorters';
    private const SINK_PULL_REPLICATIONS = 'SinkPullReplications';
    private const HUB_PULL_REPLICATIONS = 'HubPullReplications';
    private const TIME_SERIES = 'TimeSeries';
    private const DOCUMENTS_COMPRESSION = 'DocumentsCompression';
    private const ANALYZERS = 'Analyzers';
    private const LOCK_MODE = 'LockMode';
    private const OLAP_CONNECTION_STRINGS = 'OlapConnectionStrings';
    private const OLAP_ETLS = 'OlapEtls';
    private const ELASTIC_SEARCH_CONNECTION_STRINGS = 'ElasticSearchConnectionStrings';
    private const ELASTIC_SEARCH_ETLS = 'ElasticSearchEtls';
    private const POSTGRESQL_INTEGRATION = 'PostgreSQLIntegration';
    private const QUEUE_CONNECTION_STRINGS = 'QueueConnectionStrings';
    private const QUEUE_ETLS = 'QueueEtls';
    private const INDEXES_HISTORY = 'IndexesHistory';
    private const REFRESH = 'Refresh';
    private const QUEUE_SINKS = 'QueueSinks';
    private const DATA_ARCHIVAL = 'DataArchival';
    private const SNOWFLAKE_CONNECTION_STRINGS = 'SnowflakeConnectionStrings';
    private const SNOWFLAKE_ETLS = 'SnowflakeEtls';
    private const EMBEDDINGS_GENERATIONS = 'EmbeddingsGenerations';
    private const AI_CONNECTION_STRINGS = 'AiConnectionStrings';
    private const GEN_AI_ETLS = 'GenAiEtls';
    private const AI_AGENTS = 'AiAgents';
    private const REMOTE_ATTACHMENTS = 'RemoteAttachments';
    private const SCHEMA_VALIDATION = 'SchemaValidation';
    private const CDC_SINKS = 'CdcSinks';

    private string $value;

    public function __construct(string $value)
    {
        $this->setValue($value);
    }

    public function __toString(): string
    {
        return $this->getValue();
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function setValue(string $value): void
    {
        $this->value = $value;
    }

    public function isNone(): bool
    {
        return $this->value == self::NONE;
    }

    public static function none(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::NONE);
    }

    public function isConflictSolverConfig(): bool
    {
        return $this->value == self::CONFLICT_SOLVER_CONFIG;
    }

    public static function conflictSolverConfig(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::CONFLICT_SOLVER_CONFIG);
    }

    public function isSettings(): bool
    {
        return $this->value == self::SETTINGS;
    }

    public static function settings(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::SETTINGS);
    }

    public function isRevisions(): bool
    {
        return $this->value == self::REVISIONS;
    }

    public static function revisions(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::REVISIONS);
    }

    public function isExpiration(): bool
    {
        return $this->value == self::EXPIRATION;
    }

    public static function expiration(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::EXPIRATION);
    }

    public function isPeriodicBackups(): bool
    {
        return $this->value == self::PERIODIC_BACKUPS;
    }

    public static function periodicBackups(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::PERIODIC_BACKUPS);
    }

    public function isExternalReplications(): bool
    {
        return $this->value == self::EXTERNAL_REPLICATIONS;
    }

    public static function externalReplications(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::EXTERNAL_REPLICATIONS);
    }

    public function isRavenConnectionStrings(): bool
    {
        return $this->value == self::RAVEN_CONNECTION_STRINGS;
    }

    public static function ravenConnectionStrings(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::RAVEN_CONNECTION_STRINGS);
    }

    public function isSqlConnectionStrings(): bool
    {
        return $this->value == self::SQL_CONNECTION_STRINGS;
    }

    public static function sqlConnectionStrings(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::SQL_CONNECTION_STRINGS);
    }

    public function isRavenEtls(): bool
    {
        return $this->value == self::RAVEN_ETLS;
    }

    public static function ravenEtls(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::RAVEN_ETLS);
    }

    public function isSqlEtls(): bool
    {
        return $this->value == self::SQL_ETLS;
    }

    public static function sqlEtls(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::SQL_ETLS);
    }

    public function isClient(): bool
    {
        return $this->value == self::CLIENT;
    }

    public static function client(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::CLIENT);
    }

    public function isSorters(): bool
    {
        return $this->value == self::SORTERS;
    }

    public static function sorters(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::SORTERS);
    }

    public function isSinkPullReplications(): bool
    {
        return $this->value == self::SINK_PULL_REPLICATIONS;
    }

    public static function sinkPullReplications(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::SINK_PULL_REPLICATIONS);
    }

    public function isHubPullReplications(): bool
    {
        return $this->value == self::HUB_PULL_REPLICATIONS;
    }

    public static function hubPullReplications(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::HUB_PULL_REPLICATIONS);
    }

    public function isTimeSeries(): bool
    {
        return $this->value == self::TIME_SERIES;
    }

    public static function timeSeries(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::TIME_SERIES);
    }

    public function isDocumentsCompression(): bool
    {
        return $this->value == self::DOCUMENTS_COMPRESSION;
    }

    public static function documentsCompression(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::DOCUMENTS_COMPRESSION);
    }

    public function isAnalyzers(): bool
    {
        return $this->value == self::ANALYZERS;
    }

    public static function analyzers(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::ANALYZERS);
    }

    public function isLockMode(): bool
    {
        return $this->value == self::LOCK_MODE;
    }

    public static function lockMode(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::LOCK_MODE);
    }

    public function isOlapConnectionStrings(): bool
    {
        return $this->value == self::OLAP_CONNECTION_STRINGS;
    }

    public static function olapConnectionStrings(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::OLAP_CONNECTION_STRINGS);
    }

    public function isOlapEtls(): bool
    {
        return $this->value == self::OLAP_ETLS;
    }

    public static function olapEtls(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::OLAP_ETLS);
    }

    public function isElasticSearchConnectionStrings(): bool
    {
        return $this->value == self::ELASTIC_SEARCH_CONNECTION_STRINGS;
    }

    public static function elasticSearchConnectionStrings(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::ELASTIC_SEARCH_CONNECTION_STRINGS);
    }

    public function isElasticSearchEtls(): bool
    {
        return $this->value == self::ELASTIC_SEARCH_ETLS;
    }

    public static function elasticSearchEtls(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::ELASTIC_SEARCH_ETLS);
    }

    public function isPostgreSQLIntegration(): bool
    {
        return $this->value == self::POSTGRESQL_INTEGRATION;
    }

    public static function postgreSQLIntegration(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::POSTGRESQL_INTEGRATION);
    }

    public function isQueueConnectionStrings(): bool
    {
        return $this->value == self::QUEUE_CONNECTION_STRINGS;
    }

    public static function queueConnectionStrings(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::QUEUE_CONNECTION_STRINGS);
    }

    public function isQueueEtls(): bool
    {
        return $this->value == self::QUEUE_ETLS;
    }

    public static function queueEtls(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::QUEUE_ETLS);
    }

    public function isIndexesHistory(): bool
    {
        return $this->value == self::INDEXES_HISTORY;
    }

    public static function indexesHistory(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::INDEXES_HISTORY);
    }

    public function isRefresh(): bool
    {
        return $this->value == self::REFRESH;
    }

    public static function refresh(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::REFRESH);
    }

    public function isQueueSinks(): bool
    {
        return $this->value == self::QUEUE_SINKS;
    }

    public static function queueSinks(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::QUEUE_SINKS);
    }

    public function isDataArchival(): bool
    {
        return $this->value == self::DATA_ARCHIVAL;
    }

    public static function dataArchival(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::DATA_ARCHIVAL);
    }

    public function isSnowflakeConnectionStrings(): bool
    {
        return $this->value == self::SNOWFLAKE_CONNECTION_STRINGS;
    }

    public static function snowflakeConnectionStrings(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::SNOWFLAKE_CONNECTION_STRINGS);
    }

    public function isSnowflakeEtls(): bool
    {
        return $this->value == self::SNOWFLAKE_ETLS;
    }

    public static function snowflakeEtls(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::SNOWFLAKE_ETLS);
    }

    public function isEmbeddingsGenerations(): bool
    {
        return $this->value == self::EMBEDDINGS_GENERATIONS;
    }

    public static function embeddingsGenerations(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::EMBEDDINGS_GENERATIONS);
    }

    public function isAiConnectionStrings(): bool
    {
        return $this->value == self::AI_CONNECTION_STRINGS;
    }

    public static function aiConnectionStrings(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::AI_CONNECTION_STRINGS);
    }

    public function isGenAiEtls(): bool
    {
        return $this->value == self::GEN_AI_ETLS;
    }

    public static function genAiEtls(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::GEN_AI_ETLS);
    }

    public function isAiAgents(): bool
    {
        return $this->value == self::AI_AGENTS;
    }

    public static function aiAgents(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::AI_AGENTS);
    }

    public function isRemoteAttachments(): bool
    {
        return $this->value == self::REMOTE_ATTACHMENTS;
    }

    public static function remoteAttachments(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::REMOTE_ATTACHMENTS);
    }

    public function isSchemaValidation(): bool
    {
        return $this->value == self::SCHEMA_VALIDATION;
    }

    public static function schemaValidation(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::SCHEMA_VALIDATION);
    }

    public function isCdcSinks(): bool
    {
        return $this->value == self::CDC_SINKS;
    }

    public static function cdcSinks(): DatabaseRecordItemType
    {
        return new DatabaseRecordItemType(self::CDC_SINKS);
    }
}
