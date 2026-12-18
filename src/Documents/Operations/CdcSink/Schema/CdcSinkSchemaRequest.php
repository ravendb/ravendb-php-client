<?php

namespace RavenDB\Documents\Operations\CdcSink\Schema;

use RavenDB\Documents\Operations\Etl\Sql\SqlConnectionString;
use Symfony\Component\Serializer\Attribute\SerializedName;

class CdcSinkSchemaRequest
{
    #[SerializedName("Connection")]
    private ?SqlConnectionString $connection = null;

    #[SerializedName("ConnectionStringName")]
    private ?string $connectionStringName = null;

    #[SerializedName("Schemas")]
    private ?array $schemas = null;

    public function getConnection(): ?SqlConnectionString
    {
        return $this->connection;
    }

    public function setConnection(?SqlConnectionString $connection): void
    {
        $this->connection = $connection;
    }

    public function getConnectionStringName(): ?string
    {
        return $this->connectionStringName;
    }

    public function setConnectionStringName(?string $connectionStringName): void
    {
        $this->connectionStringName = $connectionStringName;
    }

    public function getSchemas(): ?array
    {
        return $this->schemas;
    }

    public function setSchemas(?array $schemas): void
    {
        $this->schemas = $schemas;
    }
}
