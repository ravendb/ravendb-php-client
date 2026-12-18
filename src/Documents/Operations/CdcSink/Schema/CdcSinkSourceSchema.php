<?php

namespace RavenDB\Documents\Operations\CdcSink\Schema;

use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

class CdcSinkSourceSchema
{
    #[SerializedName("CatalogName")]
    private ?string $catalogName = null;

    #[SerializedName("Tables")]
    private ?CdcSinkSourceTableList $tables = null;

    #[SerializedName("Errors")]
    private ?array $errors = null;

    #[SerializedName("HasPermissionToSetup")]
    private bool $hasPermissionToSetup = false;

    #[SerializedName("Warnings")]
    private ?array $warnings = null;

    #[Ignore]
    public function isSuccess(): bool
    {
        return empty($this->errors);
    }

    public function getCatalogName(): ?string
    {
        return $this->catalogName;
    }

    public function setCatalogName(?string $catalogName): void
    {
        $this->catalogName = $catalogName;
    }

    public function getTables(): ?CdcSinkSourceTableList
    {
        return $this->tables;
    }

    public function setTables(null|CdcSinkSourceTableList|array $tables): void
    {
        $this->tables = is_array($tables) ? CdcSinkSourceTableList::fromArray($tables) : $tables;
    }

    public function getErrors(): ?array
    {
        return $this->errors;
    }

    public function setErrors(?array $errors): void
    {
        $this->errors = $errors;
    }

    public function hasPermissionToSetup(): bool
    {
        return $this->hasPermissionToSetup;
    }

    public function setHasPermissionToSetup(bool $hasPermissionToSetup): void
    {
        $this->hasPermissionToSetup = $hasPermissionToSetup;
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
