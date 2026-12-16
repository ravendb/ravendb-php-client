<?php

namespace RavenDB\Documents\Operations\Etl;

use RavenDB\Type\ValueObjectInterface;

class EtlType implements ValueObjectInterface
{
    private const RAVEN = 'Raven';
    private const SQL = 'Sql';
    private const OLAP = 'Olap';
    private const ELASTIC_SEARCH = "ElasticSearch";
    private const QUEUE = "Queue";
    private const SNOWFLAKE = 'Snowflake';
    private const EMBEDDINGS_GENERATION = 'EmbeddingsGeneration';
    private const GEN_AI = 'GenAi';

    private string $value;

    public function __construct(string $value)
    {
        $this->setValue($value);
    }

    public function __toString(): string
    {
        return $this->getValue();
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function setValue(string $value): void
    {
        $this->value = $value;
    }

    public function isRaven(): bool
    {
        return $this->value == self::RAVEN;
    }

    public static function raven(): EtlType
    {
        return new EtlType(self::RAVEN);
    }

    public function isSql(): bool
    {
        return $this->value == self::SQL;
    }

    public static function sql(): EtlType
    {
        return new EtlType(self::SQL);
    }

    public function isOlap(): bool
    {
        return $this->value == self::OLAP;
    }

    public static function olap(): EtlType
    {
        return new EtlType(self::OLAP);
    }

    public function isElasticSearch(): bool
    {
        return $this->value == self::ELASTIC_SEARCH;
    }

    public static function elasticSearch(): EtlType
    {
        return new EtlType(self::ELASTIC_SEARCH);
    }

    public function isQueue(): bool
    {
        return $this->value == self::QUEUE;
    }

    public static function queue(): EtlType
    {
        return new EtlType(self::QUEUE);
    }

    public function isSnowflake(): bool
    {
        return $this->value == self::SNOWFLAKE;
    }

    public static function snowflake(): EtlType
    {
        return new EtlType(self::SNOWFLAKE);
    }

    public function isEmbeddingsGeneration(): bool
    {
        return $this->value == self::EMBEDDINGS_GENERATION;
    }

    public static function embeddingsGeneration(): EtlType
    {
        return new EtlType(self::EMBEDDINGS_GENERATION);
    }

    public function isGenAi(): bool
    {
        return $this->value == self::GEN_AI;
    }

    public static function genAi(): EtlType
    {
        return new EtlType(self::GEN_AI);
    }
}
