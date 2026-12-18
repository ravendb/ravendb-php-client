<?php

namespace RavenDB\Documents\Operations\CdcSink;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CdcSinkTaskState
{
    #[SerializedName("LastLsn")]
    private ?string $lastLsn = null;

    #[SerializedName("Tables")]
    private ?CdcSinkTableLoadStateMap $tables = null;

    #[SerializedName("ConfigurationName")]
    private ?string $configurationName = null;

    public const COLLECTION_NAME = "@cdc-states";

    public static function getDocumentId(string $configurationName): string
    {
        return self::COLLECTION_NAME . "/" . $configurationName;
    }

    public function getLastLsn(): ?string
    {
        return $this->lastLsn;
    }

    public function setLastLsn(?string $lastLsn): void
    {
        $this->lastLsn = $lastLsn;
    }

    public function getTables(): ?CdcSinkTableLoadStateMap
    {
        return $this->tables;
    }

    public function setTables(?CdcSinkTableLoadStateMap $tables): void
    {
        $this->tables = $tables;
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
