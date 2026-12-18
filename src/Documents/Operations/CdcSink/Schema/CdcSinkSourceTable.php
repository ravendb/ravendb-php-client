<?php

namespace RavenDB\Documents\Operations\CdcSink\Schema;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CdcSinkSourceTable
{
    #[SerializedName("SourceTableSchema")]
    private ?string $sourceTableSchema = null;

    #[SerializedName("SourceTableName")]
    private ?string $sourceTableName = null;

    #[SerializedName("Columns")]
    private ?CdcSinkSourceColumnList $columns = null;

    #[SerializedName("PrimaryKeyColumns")]
    private ?array $primaryKeyColumns = null;

    #[SerializedName("ForeignKeys")]
    private ?CdcSinkSourceForeignKeyList $foreignKeys = null;

    #[SerializedName("IsCdcEnabled")]
    private bool $isCdcEnabled = false;

    #[SerializedName("UnsupportedReason")]
    private ?string $unsupportedReason = null;

    #[SerializedName("Warnings")]
    private ?array $warnings = null;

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

    public function getColumns(): ?CdcSinkSourceColumnList
    {
        return $this->columns;
    }

    public function setColumns(null|CdcSinkSourceColumnList|array $columns): void
    {
        $this->columns = is_array($columns) ? CdcSinkSourceColumnList::fromArray($columns) : $columns;
    }

    public function getPrimaryKeyColumns(): ?array
    {
        return $this->primaryKeyColumns;
    }

    public function setPrimaryKeyColumns(?array $primaryKeyColumns): void
    {
        $this->primaryKeyColumns = $primaryKeyColumns;
    }

    public function getForeignKeys(): ?CdcSinkSourceForeignKeyList
    {
        return $this->foreignKeys;
    }

    public function setForeignKeys(null|CdcSinkSourceForeignKeyList|array $foreignKeys): void
    {
        $this->foreignKeys = is_array($foreignKeys) ? CdcSinkSourceForeignKeyList::fromArray($foreignKeys) : $foreignKeys;
    }

    public function isCdcEnabled(): bool
    {
        return $this->isCdcEnabled;
    }

    public function setIsCdcEnabled(bool $isCdcEnabled): void
    {
        $this->isCdcEnabled = $isCdcEnabled;
    }

    public function getUnsupportedReason(): ?string
    {
        return $this->unsupportedReason;
    }

    public function setUnsupportedReason(?string $unsupportedReason): void
    {
        $this->unsupportedReason = $unsupportedReason;
    }

    public function getWarnings(): ?array
    {
        return $this->warnings;
    }

    public function setWarnings(?array $warnings): void
    {
        $this->warnings = $warnings;
    }
}
