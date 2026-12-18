<?php

namespace RavenDB\Documents\Operations\CdcSink\Test;

use RavenDB\Documents\Operations\CdcSink\CdcSinkConfiguration;
use RavenDB\Documents\Operations\Etl\Sql\SqlConnectionString;
use Symfony\Component\Serializer\Attribute\SerializedName;

class TestCdcSinkMappingRequest
{
    #[SerializedName("Configuration")]
    private ?CdcSinkConfiguration $configuration = null;

    #[SerializedName("Connection")]
    private ?SqlConnectionString $connection = null;

    #[SerializedName("SourceTableSchema")]
    private ?string $sourceTableSchema = null;

    #[SerializedName("SourceTableName")]
    private ?string $sourceTableName = null;

    #[SerializedName("RowSelector")]
    private ?TestCdcSinkRowSelector $rowSelector = null;

    #[SerializedName("PrimaryKeyValues")]
    private ?array $primaryKeyValues = null;

    #[SerializedName("Operation")]
    private ?TestCdcSinkOperation $operation = null;

    #[SerializedName("MaxRows")]
    private int $maxRows = 1;

    public function getConfiguration(): ?CdcSinkConfiguration
    {
        return $this->configuration;
    }

    public function setConfiguration(?CdcSinkConfiguration $configuration): void
    {
        $this->configuration = $configuration;
    }

    public function getConnection(): ?SqlConnectionString
    {
        return $this->connection;
    }

    public function setConnection(?SqlConnectionString $connection): void
    {
        $this->connection = $connection;
    }

    public function getSourceTableSchema(): ?string
    {
        return $this->sourceTableSchema;
    }

    public function setSourceTableSchema(?string $sourceTableSchema): void
    {
        $this->sourceTableSchema = $sourceTableSchema;
    }

    public function getSourceTableName(): ?string
    {
        return $this->sourceTableName;
    }

    public function setSourceTableName(?string $sourceTableName): void
    {
        $this->sourceTableName = $sourceTableName;
    }

    public function getRowSelector(): ?TestCdcSinkRowSelector
    {
        return $this->rowSelector;
    }

    public function setRowSelector(?TestCdcSinkRowSelector $rowSelector): void
    {
        $this->rowSelector = $rowSelector;
    }

    public function getPrimaryKeyValues(): ?array
    {
        return $this->primaryKeyValues;
    }

    public function setPrimaryKeyValues(?array $primaryKeyValues): void
    {
        $this->primaryKeyValues = $primaryKeyValues;
    }

    public function getOperation(): ?TestCdcSinkOperation
    {
        return $this->operation;
    }

    public function setOperation(?TestCdcSinkOperation $operation): void
    {
        $this->operation = $operation;
    }

    public function getMaxRows(): int
    {
        return $this->maxRows;
    }

    public function setMaxRows(int $maxRows): void
    {
        $this->maxRows = $maxRows;
    }
}
