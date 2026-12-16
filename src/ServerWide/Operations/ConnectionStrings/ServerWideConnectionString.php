<?php

namespace RavenDB\ServerWide\Operations\ConnectionStrings;

use RavenDB\Documents\Operations\ConnectionStrings\ConnectionString;
use RavenDB\ServerWide\ConnectionStringType;

class ServerWideConnectionString
{
    private ?ConnectionString $connectionString = null;
    private ?array $excludedDatabases = null;

    public function getConnectionString(): ?ConnectionString
    {
        return $this->connectionString;
    }

    public function setConnectionString(?ConnectionString $connectionString): void
    {
        $this->connectionString = $connectionString;
    }

    public function getExcludedDatabases(): ?array
    {
        return $this->excludedDatabases;
    }

    public function setExcludedDatabases(?array $excludedDatabases): void
    {
        $this->excludedDatabases = $excludedDatabases;
    }

    public function getName(): ?string
    {
        return $this->connectionString?->getName();
    }

    public function getType(): ConnectionStringType
    {
        return $this->connectionString?->getType() ?? ConnectionStringType::none();
    }

    public static function getDatabaseRecordConnectionStringName(string $name): string
    {
        return "Server Wide Connection String, " . $name;
    }
}
