<?php

namespace RavenDB\Documents\Operations\CdcSink;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CdcSinkLinkedTableConfig
{
    #[SerializedName("SourceTableSchema")]
    private ?string $sourceTableSchema = null;

    #[SerializedName("SourceTableName")]
    private ?string $sourceTableName = null;

    #[SerializedName("PropertyName")]
    private ?string $propertyName = null;

    #[SerializedName("JoinColumns")]
    private ?array $joinColumns = null;

    #[SerializedName("LinkedCollectionName")]
    private ?string $linkedCollectionName = null;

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

    public function getJoinColumns(): ?array
    {
        return $this->joinColumns;
    }

    public function setJoinColumns(?array $joinColumns): void
    {
        $this->joinColumns = $joinColumns;
    }

    public function getLinkedCollectionName(): ?string
    {
        return $this->linkedCollectionName;
    }

    public function setLinkedCollectionName(?string $linkedCollectionName): void
    {
        $this->linkedCollectionName = $linkedCollectionName;
    }
}
