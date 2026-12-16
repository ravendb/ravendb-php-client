<?php

namespace RavenDB\Documents\Operations\OngoingTasks;

use RavenDB\Documents\Operations\Etl\RavenEtlConfiguration;
use RavenDB\Type\StringArray;
use Symfony\Component\Serializer\Attribute\SerializedName;

class OngoingTaskRavenEtlDetails extends OngoingTask
{
    #[SerializedName("DestinationUrl")]
    private ?string $destinationUrl = null;

    #[SerializedName("Configuration")]
    private ?RavenEtlConfiguration $configuration = null;

    #[SerializedName("DestinationDatabase")]
    private ?string $destinationDatabase = null;

    #[SerializedName("ConnectionStringName")]
    private ?string $connectionStringName = null;

    #[SerializedName("TopologyDiscoveryUrls")]
    private ?StringArray $topologyDiscoveryUrls = null;

    public function __construct()
    {
        $this->setTaskType(OngoingTaskType::ravenEtl());
    }

    public function getDestinationUrl(): ?string
    {
        return $this->destinationUrl;
    }

    public function setDestinationUrl(?string $destinationUrl): void
    {
        $this->destinationUrl = $destinationUrl;
    }

    public function getConfiguration(): ?RavenEtlConfiguration
    {
        return $this->configuration;
    }

    public function setConfiguration(?RavenEtlConfiguration $configuration): void
    {
        $this->configuration = $configuration;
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

    public function getTopologyDiscoveryUrls(): ?StringArray
    {
        return $this->topologyDiscoveryUrls;
    }

    public function setTopologyDiscoveryUrls(?StringArray $topologyDiscoveryUrls): void
    {
        $this->topologyDiscoveryUrls = $topologyDiscoveryUrls;
    }
}
