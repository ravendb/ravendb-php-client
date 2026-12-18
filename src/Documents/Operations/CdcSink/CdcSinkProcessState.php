<?php

namespace RavenDB\Documents\Operations\CdcSink;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CdcSinkProcessState
{
    #[SerializedName("NodeTag")]
    private ?string $nodeTag = null;

    #[SerializedName("ConfigurationName")]
    private ?string $configurationName = null;

    public static function generateItemName(string $databaseName, string $configurationName): string
    {
        return "values/" . $databaseName . "/cdcsink/" . $configurationName;
    }

    public function getNodeTag(): ?string
    {
        return $this->nodeTag;
    }

    public function setNodeTag(?string $nodeTag): void
    {
        $this->nodeTag = $nodeTag;
    }

    public function getConfigurationName(): ?string
    {
        return $this->configurationName;
    }

    public function setConfigurationName(?string $configurationName): void
    {
        $this->configurationName = $configurationName;
    }
}
