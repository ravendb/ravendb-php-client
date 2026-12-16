<?php

namespace RavenDB\Documents\Operations\OngoingTasks;

use RavenDB\Documents\Operations\Etl\ElasticSearch\ElasticSearchEtlConfiguration;
use RavenDB\Type\StringArray;
use Symfony\Component\Serializer\Attribute\SerializedName;

class OngoingTaskElasticSearchEtlDetails extends OngoingTask
{
    #[SerializedName("ConnectionStringName")]
    private ?string $connectionStringName = null;

    #[SerializedName("NodesUrls")]
    private ?StringArray $nodesUrls = null;

    #[SerializedName("Configuration")]
    private ?ElasticSearchEtlConfiguration $configuration = null;

    public function __construct()
    {
        $this->setTaskType(OngoingTaskType::elasticSearchEtl());
    }

    public function getConnectionStringName(): ?string
    {
        return $this->connectionStringName;
    }

    public function setConnectionStringName(?string $connectionStringName): void
    {
        $this->connectionStringName = $connectionStringName;
    }

    public function getNodesUrls(): ?StringArray
    {
        return $this->nodesUrls;
    }

    public function setNodesUrls(?StringArray $nodesUrls): void
    {
        $this->nodesUrls = $nodesUrls;
    }

    public function getConfiguration(): ?ElasticSearchEtlConfiguration
    {
        return $this->configuration;
    }

    public function setConfiguration(?ElasticSearchEtlConfiguration $configuration): void
    {
        $this->configuration = $configuration;
    }
}
