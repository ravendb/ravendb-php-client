<?php

namespace RavenDB\Documents\Operations\Etl\Queue;

use RavenDB\Documents\Operations\ConnectionStrings\ConnectionString;
use RavenDB\ServerWide\ConnectionStringType;
use Symfony\Component\Serializer\Attribute\SerializedName;

class QueueConnectionString extends ConnectionString
{
    #[SerializedName("BrokerType")]
    private ?QueueBrokerType $brokerType = null;

    #[SerializedName("KafkaConnectionSettings")]
    private ?KafkaConnectionSettings $kafkaConnectionSettings = null;
    #[SerializedName("RabbitMqConnectionSettings")]
    private ?RabbitMqConnectionSettings $rabbitMqConnectionSettings = null;

    #[SerializedName("AzureQueueStorageConnectionSettings")]
    private ?AzureQueueStorageConnectionSettings $azureQueueStorageConnectionSettings = null;

    #[SerializedName("AmazonSqsConnectionSettings")]
    private ?AmazonSqsConnectionSettings $amazonSqsConnectionSettings = null;

    #[SerializedName("AzureServiceBusConnectionSettings")]
    private ?AzureServiceBusConnectionSettings $azureServiceBusConnectionSettings = null;

    #[SerializedName("Type")]
    public function getType(): ConnectionStringType
    {
        return ConnectionStringType::queue();
    }

    public function getBrokerType(): ?QueueBrokerType
    {
        return $this->brokerType;
    }

    public function setBrokerType(?QueueBrokerType $brokerType): void
    {
        $this->brokerType = $brokerType;
    }

    public function getKafkaConnectionSettings(): ?KafkaConnectionSettings
    {
        return $this->kafkaConnectionSettings;
    }

    public function setKafkaConnectionSettings(?KafkaConnectionSettings $kafkaConnectionSettings): void
    {
        $this->kafkaConnectionSettings = $kafkaConnectionSettings;
    }

    public function getRabbitMqConnectionSettings(): ?RabbitMqConnectionSettings
    {
        return $this->rabbitMqConnectionSettings;
    }

    public function setRabbitMqConnectionSettings(?RabbitMqConnectionSettings $rabbitMqConnectionSettings): void
    {
        $this->rabbitMqConnectionSettings = $rabbitMqConnectionSettings;
    }

    public function getAzureQueueStorageConnectionSettings(): ?AzureQueueStorageConnectionSettings
    {
        return $this->azureQueueStorageConnectionSettings;
    }

    public function setAzureQueueStorageConnectionSettings(?AzureQueueStorageConnectionSettings $azureQueueStorageConnectionSettings): void
    {
        $this->azureQueueStorageConnectionSettings = $azureQueueStorageConnectionSettings;
    }

    public function getAmazonSqsConnectionSettings(): ?AmazonSqsConnectionSettings
    {
        return $this->amazonSqsConnectionSettings;
    }

    public function setAmazonSqsConnectionSettings(?AmazonSqsConnectionSettings $amazonSqsConnectionSettings): void
    {
        $this->amazonSqsConnectionSettings = $amazonSqsConnectionSettings;
    }

    public function getAzureServiceBusConnectionSettings(): ?AzureServiceBusConnectionSettings
    {
        return $this->azureServiceBusConnectionSettings;
    }

    public function setAzureServiceBusConnectionSettings(?AzureServiceBusConnectionSettings $azureServiceBusConnectionSettings): void
    {
        $this->azureServiceBusConnectionSettings = $azureServiceBusConnectionSettings;
    }
}
