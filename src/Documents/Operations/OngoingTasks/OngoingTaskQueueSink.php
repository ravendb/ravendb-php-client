<?php

namespace RavenDB\Documents\Operations\OngoingTasks;

use RavenDB\Documents\Operations\Etl\Queue\QueueBrokerType;
use RavenDB\Documents\Operations\QueueSink\QueueSinkConfiguration;
use Symfony\Component\Serializer\Attribute\SerializedName;

class OngoingTaskQueueSink extends OngoingTask
{
    #[SerializedName("Configuration")]
    private ?QueueSinkConfiguration $configuration = null;

    #[SerializedName("BrokerType")]
    private ?QueueBrokerType $brokerType = null;

    #[SerializedName("ConnectionStringName")]
    private ?string $connectionStringName = null;

    #[SerializedName("Url")]
    private ?string $url = null;

    public function __construct()
    {
        $this->setTaskType(OngoingTaskType::queueSink());
    }

    public function getBrokerType(): ?QueueBrokerType
    {
        return $this->brokerType;
    }

    public function setBrokerType(?QueueBrokerType $brokerType): void
    {
        $this->brokerType = $brokerType;
    }

    public function getConnectionStringName(): ?string
    {
        return $this->connectionStringName;
    }

    public function setConnectionStringName(?string $connectionStringName): void
    {
        $this->connectionStringName = $connectionStringName;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): void
    {
        $this->url = $url;
    }

    public function getConfiguration(): ?QueueSinkConfiguration
    {
        return $this->configuration;
    }

    public function setConfiguration(?QueueSinkConfiguration $configuration): void
    {
        $this->configuration = $configuration;
    }
}
