<?php

namespace RavenDB\Documents\Operations\OngoingTasks;

use RavenDB\Documents\Operations\Etl\Snowflake\SnowflakeEtlConfiguration;
use Symfony\Component\Serializer\Attribute\SerializedName;

class OngoingTaskSnowflakeEtlDetails extends OngoingTask
{
    #[SerializedName("ConnectionStringName")]
    private ?string $connectionStringName = null;

    #[SerializedName("ConnectionString")]
    private ?string $connectionString = null;

    #[SerializedName("Configuration")]
    private ?SnowflakeEtlConfiguration $configuration = null;

    public function __construct()
    {
        $this->setTaskType(OngoingTaskType::snowflakeEtl());
    }

    public function getConnectionStringName(): ?string
    {
        return $this->connectionStringName;
    }

    public function setConnectionStringName(?string $connectionStringName): void
    {
        $this->connectionStringName = $connectionStringName;
    }

    public function getConnectionString(): ?string
    {
        return $this->connectionString;
    }

    public function setConnectionString(?string $connectionString): void
    {
        $this->connectionString = $connectionString;
    }

    public function getConfiguration(): ?SnowflakeEtlConfiguration
    {
        return $this->configuration;
    }

    public function setConfiguration(?SnowflakeEtlConfiguration $configuration): void
    {
        $this->configuration = $configuration;
    }
}
