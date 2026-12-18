<?php

namespace RavenDB\Documents\Operations\OngoingTasks;

use DateTime;
use RavenDB\Documents\Operations\CdcSink\CdcSinkConfiguration;
use Symfony\Component\Serializer\Attribute\SerializedName;

class OngoingTaskCdcSink extends OngoingTask
{
    #[SerializedName("Configuration")]
    private ?CdcSinkConfiguration $configuration = null;

    #[SerializedName("ConnectionStringName")]
    private ?string $connectionStringName = null;

    #[SerializedName("FactoryName")]
    private ?string $factoryName = null;

    #[SerializedName("LastBatchTime")]
    private ?DateTime $lastBatchTime = null;

    #[SerializedName("LastCheckpoint")]
    private ?string $lastCheckpoint = null;

    #[SerializedName("SecondsSinceLastBatch")]
    private ?float $secondsSinceLastBatch = null;

    #[SerializedName("LastActivityTime")]
    private ?DateTime $lastActivityTime = null;

    #[SerializedName("SecondsSinceLastActivity")]
    private ?float $secondsSinceLastActivity = null;

    #[SerializedName("HealthIssue")]
    private ?string $healthIssue = null;

    public function __construct()
    {
        $this->setTaskType(OngoingTaskType::cdcSink());
    }

    public function getConnectionStringName(): ?string
    {
        return $this->connectionStringName;
    }

    public function setConnectionStringName(?string $connectionStringName): void
    {
        $this->connectionStringName = $connectionStringName;
    }

    public function getFactoryName(): ?string
    {
        return $this->factoryName;
    }

    public function setFactoryName(?string $factoryName): void
    {
        $this->factoryName = $factoryName;
    }

    public function getLastBatchTime(): ?DateTime
    {
        return $this->lastBatchTime;
    }

    public function setLastBatchTime(?DateTime $lastBatchTime): void
    {
        $this->lastBatchTime = $lastBatchTime;
    }

    public function getLastCheckpoint(): ?string
    {
        return $this->lastCheckpoint;
    }

    public function setLastCheckpoint(?string $lastCheckpoint): void
    {
        $this->lastCheckpoint = $lastCheckpoint;
    }

    public function getSecondsSinceLastBatch(): ?float
    {
        return $this->secondsSinceLastBatch;
    }

    public function setSecondsSinceLastBatch(?float $secondsSinceLastBatch): void
    {
        $this->secondsSinceLastBatch = $secondsSinceLastBatch;
    }

    public function getLastActivityTime(): ?DateTime
    {
        return $this->lastActivityTime;
    }

    public function setLastActivityTime(?DateTime $lastActivityTime): void
    {
        $this->lastActivityTime = $lastActivityTime;
    }

    public function getSecondsSinceLastActivity(): ?float
    {
        return $this->secondsSinceLastActivity;
    }

    public function setSecondsSinceLastActivity(?float $secondsSinceLastActivity): void
    {
        $this->secondsSinceLastActivity = $secondsSinceLastActivity;
    }

    public function getHealthIssue(): ?string
    {
        return $this->healthIssue;
    }

    public function setHealthIssue(?string $healthIssue): void
    {
        $this->healthIssue = $healthIssue;
    }

    public function getConfiguration(): ?CdcSinkConfiguration
    {
        return $this->configuration;
    }

    public function setConfiguration(?CdcSinkConfiguration $configuration): void
    {
        $this->configuration = $configuration;
    }
}
