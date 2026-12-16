<?php

namespace RavenDB\Documents\Operations\Etl\Olap;

use Symfony\Component\Serializer\Attribute\SerializedName;

class OlapEtlTable
{
    #[SerializedName("TableName")]
    private ?string $tableName = null;
    #[SerializedName("DocumentIdColumn")]
    private ?string $documentIdColumn = null;

    public function getTableName(): ?string
    {
        return $this->tableName;
    }

    public function setTableName(?string $tableName): void
    {
        $this->tableName = $tableName;
    }

    public function getDocumentIdColumn(): ?string
    {
        return $this->documentIdColumn;
    }

    public function setDocumentIdColumn(?string $documentIdColumn): void
    {
        $this->documentIdColumn = $documentIdColumn;
    }
}
