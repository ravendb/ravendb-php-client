<?php

namespace RavenDB\Documents\Operations\Etl\Snowflake;

use RavenDB\Documents\Operations\Etl\EtlConfiguration;
use RavenDB\Documents\Operations\Etl\EtlType;
use Symfony\Component\Serializer\Attribute\SerializedName;

class SnowflakeEtlConfiguration extends EtlConfiguration
{
    #[SerializedName("CommandTimeout")]
    private ?int $commandTimeout = null;

    #[SerializedName("SnowflakeTables")]
    private ?SnowflakeEtlTableList $snowflakeTables = null;

    public function __construct()
    {
        parent::__construct();
        $this->snowflakeTables = new SnowflakeEtlTableList();
    }

    #[SerializedName("EtlType")]
    public function getEtlType(): EtlType
    {
        return EtlType::snowflake();
    }

    public function getCommandTimeout(): ?int
    {
        return $this->commandTimeout;
    }

    public function setCommandTimeout(?int $commandTimeout): void
    {
        $this->commandTimeout = $commandTimeout;
    }

    public function getSnowflakeTables(): ?SnowflakeEtlTableList
    {
        return $this->snowflakeTables;
    }

    public function setSnowflakeTables(null|SnowflakeEtlTableList|array $snowflakeTables): void
    {
        $this->snowflakeTables = is_array($snowflakeTables) ? SnowflakeEtlTableList::fromArray($snowflakeTables) : $snowflakeTables;
    }
}
