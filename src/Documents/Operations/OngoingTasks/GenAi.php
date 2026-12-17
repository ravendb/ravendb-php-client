<?php

namespace RavenDB\Documents\Operations\OngoingTasks;

use RavenDB\Documents\Operations\AI\GenAiConfiguration;
use Symfony\Component\Serializer\Attribute\SerializedName;

class GenAi extends OngoingTask
{
    #[SerializedName("ConnectionStringName")]
    private ?string $connectionStringName = null;

    #[SerializedName("Configuration")]
    private ?GenAiConfiguration $configuration = null;

    #[SerializedName("ChangeVector")]
    private ?string $changeVector = null;

    public function __construct()
    {
        $this->setTaskType(OngoingTaskType::genAi());
    }

    public function getConnectionStringName(): ?string
    {
        return $this->connectionStringName;
    }

    public function setConnectionStringName(?string $connectionStringName): void
    {
        $this->connectionStringName = $connectionStringName;
    }

    public function getChangeVector(): ?string
    {
        return $this->changeVector;
    }

    public function setChangeVector(?string $changeVector): void
    {
        $this->changeVector = $changeVector;
    }

    public function getConfiguration(): ?GenAiConfiguration
    {
        return $this->configuration;
    }

    public function setConfiguration(?GenAiConfiguration $configuration): void
    {
        $this->configuration = $configuration;
    }
}
