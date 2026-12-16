<?php

namespace RavenDB\Documents\Operations\OngoingTasks;

use Symfony\Component\Serializer\Attribute\SerializedName;

class EmbeddingsGeneration extends OngoingTask
{
    #[SerializedName("ConnectionStringName")]
    private ?string $connectionStringName = null;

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
}
