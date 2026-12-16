<?php

namespace RavenDB\Documents\Operations\OngoingTasks;

use RavenDB\Documents\Operations\Etl\Olap\OlapEtlConfiguration;
use Symfony\Component\Serializer\Attribute\SerializedName;

class OngoingTaskOlapEtlDetails extends OngoingTask
{
    #[SerializedName("ConnectionStringName")]
    private ?string $connectionStringName = null;

    #[SerializedName("Destination")]
    private ?string $destination = null;

    #[SerializedName("Configuration")]
    private ?OlapEtlConfiguration $configuration = null;

    public function __construct()
    {
        $this->setTaskType(OngoingTaskType::olapEtl());
    }

    public function getConnectionStringName(): ?string
    {
        return $this->connectionStringName;
    }

    public function setConnectionStringName(?string $connectionStringName): void
    {
        $this->connectionStringName = $connectionStringName;
    }

    public function getDestination(): ?string
    {
        return $this->destination;
    }

    public function setDestination(?string $destination): void
    {
        $this->destination = $destination;
    }

    public function getConfiguration(): ?OlapEtlConfiguration
    {
        return $this->configuration;
    }

    public function setConfiguration(?OlapEtlConfiguration $configuration): void
    {
        $this->configuration = $configuration;
    }
}
