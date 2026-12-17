<?php

namespace RavenDB\Documents\Operations\OngoingTasks;

use RavenDB\Documents\Operations\AI\EmbeddingsGenerationConfiguration;
use Symfony\Component\Serializer\Attribute\SerializedName;

class EmbeddingsGeneration extends OngoingTask
{
    #[SerializedName("ConnectionStringName")]
    private ?string $connectionStringName = null;

    #[SerializedName("Configuration")]
    private ?EmbeddingsGenerationConfiguration $configuration = null;

    public function __construct()
    {
        $this->setTaskType(OngoingTaskType::embeddingsGeneration());
    }

    public function getConnectionStringName(): ?string
    {
        return $this->connectionStringName;
    }

    public function setConnectionStringName(?string $connectionStringName): void
    {
        $this->connectionStringName = $connectionStringName;
    }

    public function getConfiguration(): ?EmbeddingsGenerationConfiguration
    {
        return $this->configuration;
    }

    public function setConfiguration(?EmbeddingsGenerationConfiguration $configuration): void
    {
        $this->configuration = $configuration;
    }
}
