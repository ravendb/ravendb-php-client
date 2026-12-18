<?php

namespace RavenDB\Documents\Operations\CdcSink;

use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

class TableInfo
{
    #[SerializedName("Schema")]
    private ?string $schema = null;

    #[SerializedName("TableName")]
    private ?string $tableName = null;

    #[Ignore]
    public function getFullName(): string
    {
        return $this->schema . "." . $this->tableName;
    }

    public function equals(?TableInfo $other): bool
    {
        return $other !== null
            && strcasecmp($this->schema ?? "", $other->schema ?? "") === 0
            && strcasecmp($this->tableName ?? "", $other->tableName ?? "") === 0;
    }

    public function getSchema(): ?string
    {
        return $this->schema;
    }

    public function setSchema(?string $schema): void
    {
        $this->schema = $schema;
    }

    public function getTableName(): ?string
    {
        return $this->tableName;
    }

    public function setTableName(?string $tableName): void
    {
        $this->tableName = $tableName;
    }
}
