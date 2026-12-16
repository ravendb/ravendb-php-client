<?php

namespace RavenDB\Documents\Operations\Etl;

use DateTime;
use Symfony\Component\Serializer\Attribute\SerializedName;

class EtlProcessState
{
    #[SerializedName("ConfigurationName")]
    private ?string $configurationName = null;

    #[SerializedName("TransformationName")]
    private ?string $transformationName = null;

    #[SerializedName("LastProcessedEtagPerDbId")]
    private ?array $lastProcessedEtagPerDbId = null;

    #[SerializedName("ChangeVector")]
    private ?string $changeVector = null;

    #[SerializedName("NodeTag")]
    private ?string $nodeTag = null;

    #[SerializedName("SkippedTimeSeriesDocs")]
    private ?array $skippedTimeSeriesDocs = null;

    #[SerializedName("LastBatchTime")]
    private ?DateTime $lastBatchTime = null;

    public function getLastProcessedEtag(string $dbId, string $nodeTag): int
    {
        return $this->lastProcessedEtagPerDbId[$dbId] ?? 0;
    }

    public static function generateItemName(string $databaseName, string $configurationName, string $transformationName): string
    {
        return "values/" . $databaseName . "/etl/" . strtolower($configurationName) . "/" . strtolower($transformationName);
    }

    public function getConfigurationName(): ?string
    {
        return $this->configurationName;
    }

    public function setConfigurationName(?string $configurationName): void
    {
        $this->configurationName = $configurationName;
    }

    public function getTransformationName(): ?string
    {
        return $this->transformationName;
    }

    public function setTransformationName(?string $transformationName): void
    {
        $this->transformationName = $transformationName;
    }

    public function getLastProcessedEtagPerDbId(): ?array
    {
        return $this->lastProcessedEtagPerDbId;
    }

    public function setLastProcessedEtagPerDbId(?array $lastProcessedEtagPerDbId): void
    {
        $this->lastProcessedEtagPerDbId = $lastProcessedEtagPerDbId;
    }

    public function getChangeVector(): ?string
    {
        return $this->changeVector;
    }

    public function setChangeVector(?string $changeVector): void
    {
        $this->changeVector = $changeVector;
    }

    public function getNodeTag(): ?string
    {
        return $this->nodeTag;
    }

    public function setNodeTag(?string $nodeTag): void
    {
        $this->nodeTag = $nodeTag;
    }

    public function getSkippedTimeSeriesDocs(): ?array
    {
        return $this->skippedTimeSeriesDocs;
    }

    public function setSkippedTimeSeriesDocs(?array $skippedTimeSeriesDocs): void
    {
        $this->skippedTimeSeriesDocs = $skippedTimeSeriesDocs;
    }

    public function getLastBatchTime(): ?DateTime
    {
        return $this->lastBatchTime;
    }

    public function setLastBatchTime(?DateTime $lastBatchTime): void
    {
        $this->lastBatchTime = $lastBatchTime;
    }
}
