<?php

namespace tests\RavenDB\Test\Querying\Core\_CanQueryOnLargeXmlTest;

class Item
{
    private ?string $schemaFullName = null;
    private ?string $valueBlobString = null;

    public function getSchemaFullName(): ?string
    {
        return $this->schemaFullName;
    }

    public function setSchemaFullName(?string $schemaFullName): void
    {
        $this->schemaFullName = $schemaFullName;
    }

    public function getValueBlobString(): ?string
    {
        return $this->valueBlobString;
    }

    public function setValueBlobString(?string $valueBlobString): void
    {
        $this->valueBlobString = $valueBlobString;
    }
}
