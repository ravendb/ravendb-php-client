<?php

namespace RavenDB\Documents\Operations\Etl\Snowflake;

use RavenDB\Documents\Operations\ConnectionStrings\ConnectionString;
use RavenDB\ServerWide\ConnectionStringType;
use Symfony\Component\Serializer\Attribute\SerializedName;

class SnowflakeConnectionString extends ConnectionString
{
    #[SerializedName("ConnectionString")]
    private ?string $connectionString = null;

    #[SerializedName("Type")]
    public function getType(): ConnectionStringType
    {
        return ConnectionStringType::snowflake();
    }

    public function getConnectionString(): ?string
    {
        return $this->connectionString;
    }

    public function setConnectionString(?string $connectionString): void
    {
        $this->connectionString = $connectionString;
    }
}
