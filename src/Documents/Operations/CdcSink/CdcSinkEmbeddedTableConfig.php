<?php

namespace RavenDB\Documents\Operations\CdcSink;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CdcSinkEmbeddedTableConfig
{
    #[SerializedName("SourceTableSchema")]
    private ?string $sourceTableSchema = null;

    #[SerializedName("SourceTableName")]
    private ?string $sourceTableName = null;

    #[SerializedName("PropertyName")]
    private ?string $propertyName = null;

    #[SerializedName("Columns")]
    private ?CdcColumnMappingList $columns = null;

    #[SerializedName("PrimaryKeyColumns")]
    private ?array $primaryKeyColumns = null;

    #[SerializedName("JoinColumns")]
    private ?array $joinColumns = null;

    #[SerializedName("Type")]
    private ?CdcSinkRelationType $type = null;

    #[SerializedName("Patch")]
    private ?string $patch = null;

    #[SerializedName("OnDelete")]
    private ?CdcSinkOnDeleteConfig $onDelete = null;

    #[SerializedName("CaseSensitiveKeys")]
    private bool $caseSensitiveKeys = false;

    #[SerializedName("EmbeddedTables")]
    private ?CdcSinkEmbeddedTableConfigList $embeddedTables = null;

    #[SerializedName("LinkedTables")]
    private ?CdcSinkLinkedTableConfigList $linkedTables = null;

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

    public function getPropertyName(): ?string
    {
        return $this->propertyName;
    }

    public function setPropertyName(?string $propertyName): void
    {
        $this->propertyName = $propertyName;
    }

    public function getColumns(): ?CdcColumnMappingList
    {
        return $this->columns;
    }

    public function setColumns(null|CdcColumnMappingList|array $columns): void
    {
        $this->columns = is_array($columns) ? CdcColumnMappingList::fromArray($columns) : $columns;
    }

    public function getPrimaryKeyColumns(): ?array
    {
        return $this->primaryKeyColumns;
    }

    public function setPrimaryKeyColumns(?array $primaryKeyColumns): void
    {
        $this->primaryKeyColumns = $primaryKeyColumns;
    }

    public function getJoinColumns(): ?array
    {
        return $this->joinColumns;
    }

    public function setJoinColumns(?array $joinColumns): void
    {
        $this->joinColumns = $joinColumns;
    }

    public function getType(): ?CdcSinkRelationType
    {
        return $this->type;
    }

    public function setType(?CdcSinkRelationType $type): void
    {
        $this->type = $type;
    }

    public function getPatch(): ?string
    {
        return $this->patch;
    }

    public function setPatch(?string $patch): void
    {
        $this->patch = $patch;
    }

    public function getOnDelete(): ?CdcSinkOnDeleteConfig
    {
        return $this->onDelete;
    }

    public function setOnDelete(?CdcSinkOnDeleteConfig $onDelete): void
    {
        $this->onDelete = $onDelete;
    }

    public function isCaseSensitiveKeys(): bool
    {
        return $this->caseSensitiveKeys;
    }

    public function setCaseSensitiveKeys(bool $caseSensitiveKeys): void
    {
        $this->caseSensitiveKeys = $caseSensitiveKeys;
    }

    public function getEmbeddedTables(): ?CdcSinkEmbeddedTableConfigList
    {
        return $this->embeddedTables;
    }

    public function setEmbeddedTables(null|CdcSinkEmbeddedTableConfigList|array $embeddedTables): void
    {
        $this->embeddedTables = is_array($embeddedTables) ? CdcSinkEmbeddedTableConfigList::fromArray($embeddedTables) : $embeddedTables;
    }

    public function getLinkedTables(): ?CdcSinkLinkedTableConfigList
    {
        return $this->linkedTables;
    }

    public function setLinkedTables(null|CdcSinkLinkedTableConfigList|array $linkedTables): void
    {
        $this->linkedTables = is_array($linkedTables) ? CdcSinkLinkedTableConfigList::fromArray($linkedTables) : $linkedTables;
    }
}
