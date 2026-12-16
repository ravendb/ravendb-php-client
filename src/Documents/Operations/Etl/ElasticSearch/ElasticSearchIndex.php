<?php

namespace RavenDB\Documents\Operations\Etl\ElasticSearch;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ElasticSearchIndex
{
    #[SerializedName("IndexName")]
    private ?string $indexName = null;
    #[SerializedName("DocumentIdProperty")]
    private ?string $documentIdProperty = null;
    #[SerializedName("InsertOnlyMode")]
    private bool $insertOnlyMode = false;

    public function getIndexName(): ?string
    {
        return $this->indexName;
    }

    public function setIndexName(?string $indexName): void
    {
        $this->indexName = $indexName;
    }

    public function getDocumentIdProperty(): ?string
    {
        return $this->documentIdProperty;
    }

    public function setDocumentIdProperty(?string $documentIdProperty): void
    {
        $this->documentIdProperty = $documentIdProperty;
    }

    public function isInsertOnlyMode(): bool
    {
        return $this->insertOnlyMode;
    }

    public function setInsertOnlyMode(bool $insertOnlyMode): void
    {
        $this->insertOnlyMode = $insertOnlyMode;
    }
}
