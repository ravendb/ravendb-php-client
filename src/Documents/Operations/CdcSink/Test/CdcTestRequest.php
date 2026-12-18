<?php

namespace RavenDB\Documents\Operations\CdcSink\Test;

use RavenDB\Documents\Operations\CdcSink\CdcSinkConfiguration;
use RavenDB\Documents\Operations\Etl\Sql\SqlConnectionString;
use Symfony\Component\Serializer\Attribute\SerializedName;

class CdcTestRequest
{
    #[SerializedName("Configuration")]
    private ?CdcSinkConfiguration $configuration = null;

    #[SerializedName("Connection")]
    private ?SqlConnectionString $connection = null;

    public function getConfiguration(): ?CdcSinkConfiguration
    {
        return $this->configuration;
    }

    public function setConfiguration(?CdcSinkConfiguration $configuration): void
    {
        $this->configuration = $configuration;
    }

    public function getConnection(): ?SqlConnectionString
    {
        return $this->connection;
    }

    public function setConnection(?SqlConnectionString $connection): void
    {
        $this->connection = $connection;
    }
}
