<?php

namespace RavenDB\ServerWide\Operations;

use Closure;
use RavenDB\Documents\Indexes\Analysis\AnalyzerDefinition;
use RavenDB\Documents\Indexes\Analysis\AnalyzerDefinitionArray;
use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Operations\Configuration\ClientConfiguration;
use RavenDB\Documents\Operations\Expiration\ExpirationConfiguration;
use RavenDB\Documents\Operations\Refresh\RefreshConfiguration;
use RavenDB\Documents\Operations\Revisions\RevisionsConfiguration;
use RavenDB\Documents\Operations\TimeSeries\TimeSeriesConfiguration;
use RavenDB\Documents\Queries\Sorting\SorterDefinition;
use RavenDB\Documents\Queries\Sorting\SorterDefinitionArray;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Extensions\JsonExtensions;
use RavenDB\ServerWide\DatabaseLockMode;
use RavenDB\ServerWide\DatabaseRecord;
use RavenDB\ServerWide\DatabaseTopology;
use RavenDB\ServerWide\DocumentsCompressionConfiguration;
use RavenDB\Type\StringList;
use RavenDB\Utils\StringUtils;

final class DatabaseRecordBuilder implements
    DatabaseRecordBuilderInitializerInterface,
    DatabaseRecordBuilderInterface,
    TopologyConfigurationBuilderInterface,
    EtlConfigurationBuilderInterface,
    ConnectionStringConfigurationBuilderInterface,
    BackupConfigurationBuilderInterface,
    IntegrationConfigurationBuilderInterface,
    ReplicationConfigurationBuilderInterface
{
    private DatabaseRecord $databaseRecord;

    private function __construct()
    {
        $this->databaseRecord = new DatabaseRecord();
    }

    public static function create(): DatabaseRecordBuilderInitializerInterface
    {
        return new DatabaseRecordBuilder();
    }

    public function regular(string $databaseName): DatabaseRecordBuilderInterface
    {
        if (StringUtils::isBlank($databaseName)) {
            throw new IllegalArgumentException("DatabaseName cannot be null or empty");
        }

        $this->databaseRecord->setDatabaseName($databaseName);
        return $this;
    }

    public function toDatabaseRecord(): DatabaseRecord
    {
        return $this->databaseRecord;
    }

    public function withTopology(DatabaseTopology|Closure $topologyOrBuilder): DatabaseRecordBuilderBaseInterface
    {
        if ($topologyOrBuilder instanceof Closure) {
            $topologyOrBuilder($this);
            return $this;
        }

        $this->databaseRecord->setTopology($topologyOrBuilder);
        return $this;
    }

    public function withReplicationFactor(int $replicationFactor): DatabaseRecordBuilderBaseInterface
    {
        $this->topology()->setReplicationFactor($replicationFactor);
        return $this;
    }

    public function addNode(string $nodeTag): TopologyConfigurationBuilderInterface
    {
        $topology = $this->topology();
        if ($topology->getMembers() == null) {
            $topology->setMembers(new StringList());
        }
        $topology->getMembers()->append($nodeTag);
        return $this;
    }

    public function enableDynamicNodesDistribution(): TopologyConfigurationBuilderInterface
    {
        $this->topology()->setDynamicNodesDistribution(true);
        return $this;
    }

    public function disabled(): DatabaseRecordBuilderBaseInterface
    {
        $this->databaseRecord->setDisabled(true);
        return $this;
    }

    public function encrypted(): DatabaseRecordBuilderBaseInterface
    {
        $this->databaseRecord->setEncrypted(true);
        return $this;
    }

    public function withLockMode(DatabaseLockMode $lockMode): DatabaseRecordBuilderBaseInterface
    {
        $this->databaseRecord->setLockMode($lockMode);
        return $this;
    }

    public function configureDocumentsCompression(DocumentsCompressionConfiguration $configuration): DatabaseRecordBuilderBaseInterface
    {
        $this->databaseRecord->setDocumentsCompression($configuration);
        return $this;
    }

    public function withSorters(SorterDefinition ...$sorterDefinitions): DatabaseRecordBuilderBaseInterface
    {
        if (empty($sorterDefinitions)) {
            return $this;
        }

        $sorters = $this->databaseRecord->getSorters() ?? new SorterDefinitionArray();
        foreach ($sorterDefinitions as $sorterDefinition) {
            $sorters->offsetSet($sorterDefinition->getName(), $sorterDefinition);
        }
        $this->databaseRecord->setSorters($sorters);
        return $this;
    }

    public function withAnalyzers(AnalyzerDefinition ...$analyzerDefinitions): DatabaseRecordBuilderBaseInterface
    {
        if (empty($analyzerDefinitions)) {
            return $this;
        }

        $analyzers = $this->databaseRecord->getAnalyzers() ?? new AnalyzerDefinitionArray();
        foreach ($analyzerDefinitions as $analyzerDefinition) {
            $analyzers->offsetSet($analyzerDefinition->getName(), $analyzerDefinition);
        }
        $this->databaseRecord->setAnalyzers($analyzers);
        return $this;
    }

    public function withIndexes(IndexDefinition ...$indexDefinitions): DatabaseRecordBuilderBaseInterface
    {
        if (empty($indexDefinitions)) {
            return $this;
        }

        $indexes = $this->databaseRecord->getIndexes() ?? [];
        foreach ($indexDefinitions as $indexDefinition) {
            $indexes[$indexDefinition->getName()] = $this->toArray($indexDefinition);
        }
        $this->databaseRecord->setIndexes($indexes);
        return $this;
    }

    public function withSettings(array $settings): DatabaseRecordBuilderBaseInterface
    {
        $this->databaseRecord->setSettings($settings);
        return $this;
    }

    public function configureRevisions(RevisionsConfiguration $configuration): DatabaseRecordBuilderBaseInterface
    {
        $this->databaseRecord->setRevisions($configuration);
        return $this;
    }

    public function configureRevisionsBin(object|array $configuration): DatabaseRecordBuilderBaseInterface
    {
        $this->databaseRecord->setRevisionsBin($this->toArray($configuration));
        return $this;
    }

    public function withEtls(Closure $builder): DatabaseRecordBuilderBaseInterface
    {
        $builder($this);
        return $this;
    }

    public function withBackups(Closure $builder): DatabaseRecordBuilderBaseInterface
    {
        $builder($this);
        return $this;
    }

    public function withReplication(Closure $builder): DatabaseRecordBuilderBaseInterface
    {
        $builder($this);
        return $this;
    }

    public function withConnectionStrings(Closure $builder): DatabaseRecordBuilderBaseInterface
    {
        $builder($this);
        return $this;
    }

    public function withIntegrations(Closure $builder): DatabaseRecordBuilderBaseInterface
    {
        $builder($this);
        return $this;
    }

    public function configureClient(ClientConfiguration $configuration): DatabaseRecordBuilderBaseInterface
    {
        $this->databaseRecord->setClient($configuration);
        return $this;
    }

    public function configureStudio(object|array $configuration): DatabaseRecordBuilderBaseInterface
    {
        $this->databaseRecord->setStudio($this->toArray($configuration));
        return $this;
    }

    public function configureRefresh(RefreshConfiguration $configuration): DatabaseRecordBuilderBaseInterface
    {
        $this->databaseRecord->setRefresh($configuration);
        return $this;
    }

    public function configureExpiration(ExpirationConfiguration $configuration): DatabaseRecordBuilderBaseInterface
    {
        $this->databaseRecord->setExpiration($configuration);
        return $this;
    }

    public function configureTimeSeries(TimeSeriesConfiguration $configuration): DatabaseRecordBuilderBaseInterface
    {
        $this->databaseRecord->setTimeSeries($configuration);
        return $this;
    }

    public function addPeriodicBackup(object|array $configuration): BackupConfigurationBuilderInterface
    {
        $this->databaseRecord->setPeriodicBackups($this->append($this->databaseRecord->getPeriodicBackups(), $configuration));
        return $this;
    }

    public function configurePostgreSql(object|array $configuration): IntegrationConfigurationBuilderInterface
    {
        $integrations = $this->databaseRecord->getIntegrations() ?? [];
        $integrations['PostgreSql'] = $this->toArray($configuration);
        $this->databaseRecord->setIntegrations($integrations);
        return $this;
    }

    public function addExternalReplication(object|array $configuration): ReplicationConfigurationBuilderInterface
    {
        $this->databaseRecord->setExternalReplications($this->append($this->databaseRecord->getExternalReplications(), $configuration));
        return $this;
    }

    public function addPullReplicationSink(object|array $configuration): ReplicationConfigurationBuilderInterface
    {
        $this->databaseRecord->setSinkPullReplications($this->append($this->databaseRecord->getSinkPullReplications(), $configuration));
        return $this;
    }

    public function addPullReplicationHub(object|array $configuration): ReplicationConfigurationBuilderInterface
    {
        $this->databaseRecord->setHubPullReplications($this->append($this->databaseRecord->getHubPullReplications(), $configuration));
        return $this;
    }

    public function addRavenEtl(object|array $configuration): EtlConfigurationBuilderInterface
    {
        $this->databaseRecord->setRavenEtls($this->append($this->databaseRecord->getRavenEtls(), $configuration));
        return $this;
    }

    public function addSqlEtl(object|array $configuration): EtlConfigurationBuilderInterface
    {
        $this->databaseRecord->setSqlEtls($this->append($this->databaseRecord->getSqlEtls(), $configuration));
        return $this;
    }

    public function addElasticSearchEtl(object|array $configuration): EtlConfigurationBuilderInterface
    {
        $this->databaseRecord->setElasticSearchEtls($this->append($this->databaseRecord->getElasticSearchEtls(), $configuration));
        return $this;
    }

    public function addOlapEtl(object|array $configuration): EtlConfigurationBuilderInterface
    {
        $this->databaseRecord->setOlapEtls($this->append($this->databaseRecord->getOlapEtls(), $configuration));
        return $this;
    }

    public function addQueueEtl(object|array $configuration): EtlConfigurationBuilderInterface
    {
        $this->databaseRecord->setQueueEtls($this->append($this->databaseRecord->getQueueEtls(), $configuration));
        return $this;
    }

    public function addSnowflakeEtl(object|array $configuration): EtlConfigurationBuilderInterface
    {
        $this->databaseRecord->setSnowflakeEtls($this->append($this->databaseRecord->getSnowflakeEtls(), $configuration));
        return $this;
    }

    public function addEmbeddingsGeneration(object|array $configuration): EtlConfigurationBuilderInterface
    {
        $this->databaseRecord->setEmbeddingsGenerations($this->append($this->databaseRecord->getEmbeddingsGenerations(), $configuration));
        return $this;
    }

    public function addRavenConnectionString(object|array $connectionString): ConnectionStringConfigurationBuilderInterface
    {
        $this->databaseRecord->setRavenConnectionStrings($this->putByName($this->databaseRecord->getRavenConnectionStrings(), $connectionString));
        return $this;
    }

    public function addSqlConnectionString(object|array $connectionString): ConnectionStringConfigurationBuilderInterface
    {
        $this->databaseRecord->setSqlConnectionStrings($this->putByName($this->databaseRecord->getSqlConnectionStrings(), $connectionString));
        return $this;
    }

    public function addOlapConnectionString(object|array $connectionString): ConnectionStringConfigurationBuilderInterface
    {
        $this->databaseRecord->setOlapConnectionStrings($this->putByName($this->databaseRecord->getOlapConnectionStrings(), $connectionString));
        return $this;
    }

    public function addElasticSearchConnectionString(object|array $connectionString): ConnectionStringConfigurationBuilderInterface
    {
        $this->databaseRecord->setElasticSearchConnectionStrings($this->putByName($this->databaseRecord->getElasticSearchConnectionStrings(), $connectionString));
        return $this;
    }

    public function addQueueConnectionString(object|array $connectionString): ConnectionStringConfigurationBuilderInterface
    {
        $this->databaseRecord->setQueueConnectionStrings($this->putByName($this->databaseRecord->getQueueConnectionStrings(), $connectionString));
        return $this;
    }

    public function addSnowflakeConnectionString(object|array $connectionString): ConnectionStringConfigurationBuilderInterface
    {
        $this->databaseRecord->setSnowflakeConnectionStrings($this->putByName($this->databaseRecord->getSnowflakeConnectionStrings(), $connectionString));
        return $this;
    }

    public function addAiConnectionString(object|array $connectionString): ConnectionStringConfigurationBuilderInterface
    {
        $this->databaseRecord->setAiConnectionStrings($this->putByName($this->databaseRecord->getAiConnectionStrings(), $connectionString));
        return $this;
    }

    private function topology(): DatabaseTopology
    {
        if ($this->databaseRecord->getTopology() == null) {
            $this->databaseRecord->setTopology(new DatabaseTopology());
        }

        return $this->databaseRecord->getTopology();
    }

    private function append(?array $items, object|array $item): array
    {
        $items ??= [];
        $items[] = $this->toArray($item);
        return $items;
    }

    private function putByName(?array $items, object|array $item): array
    {
        $item = $this->toArray($item);
        if (empty($item['Name'])) {
            throw new IllegalArgumentException("Connection string name cannot be null or empty");
        }

        $items ??= [];
        $items[$item['Name']] = $item;
        return $items;
    }

    private function toArray(object|array $value): array
    {
        return is_array($value) ? $value : JsonExtensions::getDefaultMapper()->normalize($value, 'json');
    }
}
