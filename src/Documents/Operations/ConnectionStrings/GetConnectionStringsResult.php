<?php

namespace RavenDB\Documents\Operations\ConnectionStrings;

use RavenDB\Documents\Operations\AI\AiConnectionStringMap;
use RavenDB\Documents\Operations\Etl\ElasticSearch\ElasticSearchConnectionStringMap;
use RavenDB\Documents\Operations\Etl\Olap\OlapConnectionStringMap;
use RavenDB\Documents\Operations\Etl\Queue\QueueConnectionStringMap;
use RavenDB\Documents\Operations\Etl\RavenConnectionStringMap;
use RavenDB\Documents\Operations\Etl\Snowflake\SnowflakeConnectionStringMap;
use RavenDB\Documents\Operations\Etl\Sql\SqlConnectionStringMap;
use Symfony\Component\Serializer\Attribute\SerializedName;

class GetConnectionStringsResult
{
    #[SerializedName("RavenConnectionStrings")]
    private ?RavenConnectionStringMap $ravenConnectionStrings = null;

    #[SerializedName("SqlConnectionStrings")]
    private ?SqlConnectionStringMap $sqlConnectionStrings = null;

    #[SerializedName("OlapConnectionStrings")]
    private ?OlapConnectionStringMap $olapConnectionStrings = null;

    #[SerializedName("ElasticSearchConnectionStrings")]
    private ?ElasticSearchConnectionStringMap $elasticSearchConnectionStrings = null;

    #[SerializedName("QueueConnectionStrings")]
    private ?QueueConnectionStringMap $queueConnectionStrings = null;

    #[SerializedName("SnowflakeConnectionStrings")]
    private ?SnowflakeConnectionStringMap $snowflakeConnectionStrings = null;

    #[SerializedName("AiConnectionStrings")]
    private ?AiConnectionStringMap $aiConnectionStrings = null;

    public function getRavenConnectionStrings(): ?RavenConnectionStringMap
    {
        return $this->ravenConnectionStrings;
    }

    public function setRavenConnectionStrings(?RavenConnectionStringMap $ravenConnectionStrings): void
    {
        $this->ravenConnectionStrings = $ravenConnectionStrings;
    }

    public function getSqlConnectionStrings(): ?SqlConnectionStringMap
    {
        return $this->sqlConnectionStrings;
    }

    public function setSqlConnectionStrings(?SqlConnectionStringMap $sqlConnectionStrings): void
    {
        $this->sqlConnectionStrings = $sqlConnectionStrings;
    }

    public function getOlapConnectionStrings(): ?OlapConnectionStringMap
    {
        return $this->olapConnectionStrings;
    }

    public function setOlapConnectionStrings(?OlapConnectionStringMap $olapConnectionStrings): void
    {
        $this->olapConnectionStrings = $olapConnectionStrings;
    }

    public function getElasticSearchConnectionStrings(): ?ElasticSearchConnectionStringMap
    {
        return $this->elasticSearchConnectionStrings;
    }

    public function setElasticSearchConnectionStrings(?ElasticSearchConnectionStringMap $elasticSearchConnectionStrings): void
    {
        $this->elasticSearchConnectionStrings = $elasticSearchConnectionStrings;
    }

    public function getQueueConnectionStrings(): ?QueueConnectionStringMap
    {
        return $this->queueConnectionStrings;
    }

    public function setQueueConnectionStrings(?QueueConnectionStringMap $queueConnectionStrings): void
    {
        $this->queueConnectionStrings = $queueConnectionStrings;
    }

    public function getSnowflakeConnectionStrings(): ?SnowflakeConnectionStringMap
    {
        return $this->snowflakeConnectionStrings;
    }

    public function setSnowflakeConnectionStrings(?SnowflakeConnectionStringMap $snowflakeConnectionStrings): void
    {
        $this->snowflakeConnectionStrings = $snowflakeConnectionStrings;
    }

    public function getAiConnectionStrings(): ?AiConnectionStringMap
    {
        return $this->aiConnectionStrings;
    }

    public function setAiConnectionStrings(?AiConnectionStringMap $aiConnectionStrings): void
    {
        $this->aiConnectionStrings = $aiConnectionStrings;
    }
}
