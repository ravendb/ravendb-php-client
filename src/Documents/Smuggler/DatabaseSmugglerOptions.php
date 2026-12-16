<?php

namespace RavenDB\Documents\Smuggler;

use ArrayObject;
use RavenDB\Type\StringArray;

class DatabaseSmugglerOptions
{
    public const DEFAULT_OPERATE_ON_TYPES = [
        'Indexes',
        'Documents',
        'RevisionDocuments',
        'Conflicts',
        'DatabaseRecord',
        'ReplicationHubCertificates',
        'Identities',
        'CompareExchange',
        'Attachments',
        'CounterGroups',
        'Subscriptions',
        'TimeSeries',
        'TimeSeriesDeletedRanges',
    ];

    public const DEFAULT_OPERATE_ON_DATABASE_RECORD_TYPES = [
        'Client',
        'ConflictSolverConfig',
        'Expiration',
        'ExternalReplications',
        'PeriodicBackups',
        'RavenConnectionStrings',
        'RavenEtls',
        'Revisions',
        'Settings',
        'SqlConnectionStrings',
        'Sorters',
        'SqlEtls',
        'HubPullReplications',
        'SinkPullReplications',
        'TimeSeries',
        'DocumentsCompression',
        'Analyzers',
        'LockMode',
        'OlapConnectionStrings',
        'OlapEtls',
        'ElasticSearchConnectionStrings',
        'ElasticSearchEtls',
        'PostgreSQLIntegration',
        'QueueConnectionStrings',
        'QueueEtls',
        'IndexesHistory',
        'Refresh',
        'DataArchival',
        'QueueSinks',
        'SnowflakeEtls',
        'SnowflakeConnectionStrings',
        'EmbeddingsGenerations',
        'AiConnectionStrings',
        'GenAiEtls',
        'AiAgents',
        'RemoteAttachments',
        'SchemaValidation',
        'CdcSinks',
    ];

    private const DEFAULT_MAX_STEPS_FOR_TRANSFORM_SCRIPT = 10 * 1000;

    private DatabaseItemTypeSet $operateOnTypes;
    private DatabaseRecordItemTypeSet $operateOnDatabaseRecordTypes;
    private bool $includeExpired = true;
    private bool $includeArtificial = false;
    private bool $includeArchived = true;
    private bool $removeAnalyzers = false;
    private ?string $transformScript = null;
    private int $maxStepsForTransformScript = self::DEFAULT_MAX_STEPS_FOR_TRANSFORM_SCRIPT;
    private ?string $encryptionKey = null;
    private StringArray $collections;
    private ?int $maxReadOpsPerSecond = null;
    private bool $skipCorruptedData = false;

    public function __construct()
    {
        $this->operateOnTypes = DatabaseItemTypeSet::fromArray(self::DEFAULT_OPERATE_ON_TYPES);
        $this->operateOnDatabaseRecordTypes = DatabaseRecordItemTypeSet::fromArray(self::DEFAULT_OPERATE_ON_DATABASE_RECORD_TYPES);
        $this->collections = new StringArray();
    }

    public function getOperateOnTypes(): DatabaseItemTypeSet
    {
        return $this->operateOnTypes;
    }

    /**
     * @param DatabaseItemTypeSet|array<DatabaseItemType|string> $operateOnTypes
     */
    public function setOperateOnTypes(DatabaseItemTypeSet|array $operateOnTypes): void
    {
        $this->operateOnTypes = is_array($operateOnTypes) ? DatabaseItemTypeSet::fromArray($operateOnTypes) : $operateOnTypes;
    }

    public function getOperateOnDatabaseRecordTypes(): DatabaseRecordItemTypeSet
    {
        return $this->operateOnDatabaseRecordTypes;
    }

    /**
     * @param DatabaseRecordItemTypeSet|array<DatabaseRecordItemType|string> $operateOnDatabaseRecordTypes
     */
    public function setOperateOnDatabaseRecordTypes(DatabaseRecordItemTypeSet|array $operateOnDatabaseRecordTypes): void
    {
        $this->operateOnDatabaseRecordTypes = is_array($operateOnDatabaseRecordTypes)
            ? DatabaseRecordItemTypeSet::fromArray($operateOnDatabaseRecordTypes)
            : $operateOnDatabaseRecordTypes;
    }

    public function isIncludeExpired(): bool
    {
        return $this->includeExpired;
    }

    public function setIncludeExpired(bool $includeExpired): void
    {
        $this->includeExpired = $includeExpired;
    }

    public function isIncludeArtificial(): bool
    {
        return $this->includeArtificial;
    }

    public function setIncludeArtificial(bool $includeArtificial): void
    {
        $this->includeArtificial = $includeArtificial;
    }

    public function isIncludeArchived(): bool
    {
        return $this->includeArchived;
    }

    public function setIncludeArchived(bool $includeArchived): void
    {
        $this->includeArchived = $includeArchived;
    }

    public function isRemoveAnalyzers(): bool
    {
        return $this->removeAnalyzers;
    }

    public function setRemoveAnalyzers(bool $removeAnalyzers): void
    {
        $this->removeAnalyzers = $removeAnalyzers;
    }

    public function getTransformScript(): ?string
    {
        return $this->transformScript;
    }

    public function setTransformScript(?string $transformScript): void
    {
        $this->transformScript = $transformScript;
    }

    public function getMaxStepsForTransformScript(): int
    {
        return $this->maxStepsForTransformScript;
    }

    public function setMaxStepsForTransformScript(int $maxStepsForTransformScript): void
    {
        $this->maxStepsForTransformScript = $maxStepsForTransformScript;
    }

    public function getEncryptionKey(): ?string
    {
        return $this->encryptionKey;
    }

    public function setEncryptionKey(?string $encryptionKey): void
    {
        $this->encryptionKey = $encryptionKey;
    }

    public function getCollections(): StringArray
    {
        return $this->collections;
    }

    public function setCollections(StringArray|array $collections): void
    {
        $this->collections = is_array($collections) ? StringArray::fromArray($collections) : $collections;
    }

    public function getMaxReadOpsPerSecond(): ?int
    {
        return $this->maxReadOpsPerSecond;
    }

    public function setMaxReadOpsPerSecond(?int $maxReadOpsPerSecond): void
    {
        $this->maxReadOpsPerSecond = $maxReadOpsPerSecond;
    }

    public function isSkipCorruptedData(): bool
    {
        return $this->skipCorruptedData;
    }

    public function setSkipCorruptedData(bool $skipCorruptedData): void
    {
        $this->skipCorruptedData = $skipCorruptedData;
    }

    public function toRequestBody(): array
    {
        $body = [
            'OperateOnTypes' => self::joinFlags($this->operateOnTypes),
            'IncludeExpired' => $this->includeExpired,
            'IncludeArtificial' => $this->includeArtificial,
            'IncludeArchived' => $this->includeArchived,
            'RemoveAnalyzers' => $this->removeAnalyzers,
            'TransformScript' => $this->transformScript,
            'MaxStepsForTransformScript' => $this->maxStepsForTransformScript,
            'EncryptionKey' => $this->encryptionKey,
            'Collections' => array_values($this->collections->getArrayCopy()),
            'MaxReadOpsPerSecond' => $this->maxReadOpsPerSecond,
            'SkipCorruptedData' => $this->skipCorruptedData,
        ];

        // older servers reject record types they do not know, so the default selection is left to the server
        if (!$this->hasDefaultDatabaseRecordTypes()) {
            $body['OperateOnDatabaseRecordTypes'] = self::joinFlags($this->operateOnDatabaseRecordTypes);
        }

        return $body;
    }

    private function hasDefaultDatabaseRecordTypes(): bool
    {
        $selected = array_unique(array_map('strval', $this->operateOnDatabaseRecordTypes->getArrayCopy()));
        $defaults = self::DEFAULT_OPERATE_ON_DATABASE_RECORD_TYPES;
        return count($selected) === count($defaults) && empty(array_diff($defaults, $selected));
    }

    private static function joinFlags(ArrayObject $flags): string
    {
        $values = array_values(array_unique(array_map('strval', $flags->getArrayCopy())));
        return empty($values) ? 'None' : implode(', ', $values);
    }
}
