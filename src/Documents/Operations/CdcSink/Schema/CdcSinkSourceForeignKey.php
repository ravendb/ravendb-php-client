<?php

namespace RavenDB\Documents\Operations\CdcSink\Schema;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CdcSinkSourceForeignKey
{
    #[SerializedName("Columns")]
    private ?array $columns = null;

    #[SerializedName("ReferencedSchema")]
    private ?string $referencedSchema = null;

    #[SerializedName("ReferencedTable")]
    private ?string $referencedTable = null;

    #[SerializedName("ReferencedColumns")]
    private ?array $referencedColumns = null;

    public function getColumns(): ?array
    {
        return $this->columns;
    }

    public function setColumns(?array $columns): void
    {
        $this->columns = $columns;
    }

    public function getReferencedSchema(): ?string
    {
        return $this->referencedSchema;
    }

    public function setReferencedSchema(?string $referencedSchema): void
    {
        $this->referencedSchema = $referencedSchema;
    }

    public function getReferencedTable(): ?string
    {
        return $this->referencedTable;
    }

    public function setReferencedTable(?string $referencedTable): void
    {
        $this->referencedTable = $referencedTable;
    }

    public function getReferencedColumns(): ?array
    {
        return $this->referencedColumns;
    }

    public function setReferencedColumns(?array $referencedColumns): void
    {
        $this->referencedColumns = $referencedColumns;
    }
}
