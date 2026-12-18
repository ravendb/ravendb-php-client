<?php

namespace RavenDB\Documents\Operations\QueueSink;

use Symfony\Component\Serializer\Attribute\SerializedName;

class QueueSinkProcessState
{
    #[SerializedName("NodeTag")]
    private ?string $nodeTag = null;

    #[SerializedName("ConfigurationName")]
    private ?string $configurationName = null;

    #[SerializedName("ScriptName")]
    private ?string $scriptName = null;

    public static function generateItemName(string $databaseName, string $configurationName, string $scriptName): string
    {
        return "values/" . $databaseName . "/queuesink/" . strtolower($configurationName) . "/" . strtolower($scriptName);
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

    public function getScriptName(): ?string
    {
        return $this->scriptName;
    }

    public function setScriptName(?string $scriptName): void
    {
        $this->scriptName = $scriptName;
    }
}
