<?php

namespace RavenDB\Documents\Operations\OngoingTasks;

use RavenDB\Documents\Operations\Etl\Sql\SqlEtlConfiguration;
use Symfony\Component\Serializer\Attribute\SerializedName;

class OngoingTaskSqlEtlDetails extends OngoingTask
{
    #[SerializedName("Configuration")]
    private ?SqlEtlConfiguration $configuration = null;

    #[SerializedName("DestinationServer")]
    private ?string $destinationServer = null;

    #[SerializedName("DestinationDatabase")]
    private ?string $destinationDatabase = null;

    #[SerializedName("ConnectionStringName")]
    private ?string $connectionStringName = null;

    #[SerializedName("ConnectionStringDefined")]
    private bool $connectionStringDefined = false;

    public function __construct()
    {
        $this->setTaskType(OngoingTaskType::sqlEtl());
    }

    public function getConfiguration(): ?SqlEtlConfiguration
    {
        return $this->configuration;
    }

    public function setConfiguration(?SqlEtlConfiguration $configuration): void
    {
        $this->configuration = $configuration;
    }

    public function getDestinationServer(): ?string
    {
        return $this->destinationServer;
    }

    public function setDestinationServer(?string $destinationServer): void
    {
        $this->destinationServer = $destinationServer;
    }

    public function getDestinationDatabase(): ?string
    {
        return $this->destinationDatabase;
    }

    public function setDestinationDatabase(?string $destinationDatabase): void
    {
        $this->destinationDatabase = $destinationDatabase;
    }

    public function getConnectionStringName(): ?string
    {
        return $this->connectionStringName;
    }

    public function setConnectionStringName(?string $connectionStringName): void
    {
        $this->connectionStringName = $connectionStringName;
    }

    public function isConnectionStringDefined(): bool
    {
        return $this->connectionStringDefined;
    }

    public function setConnectionStringDefined(bool $connectionStringDefined): void
    {
        $this->connectionStringDefined = $connectionStringDefined;
    }
}
