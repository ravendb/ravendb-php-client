<?php

namespace RavenDB\Documents\Operations\Etl\ElasticSearch;

use RavenDB\Documents\Operations\ConnectionStrings\ConnectionString;
use RavenDB\Documents\Operations\Etl\ElasticSearch\Authentication\ElasticSearchAuthentication;
use RavenDB\ServerWide\ConnectionStringType;
use RavenDB\Type\StringArray;
use Symfony\Component\Serializer\Attribute\SerializedName;

class ElasticSearchConnectionString extends ConnectionString
{
    #[SerializedName("Nodes")]
    private ?StringArray $nodes = null;

    #[SerializedName("Authentication")]
    private ?ElasticSearchAuthentication $authentication = null;

    #[SerializedName("EnableCompatibilityMode")]
    private bool $enableCompatibilityMode = false;

    #[SerializedName("Type")]
    public function getType(): ConnectionStringType
    {
        return ConnectionStringType::elasticSearch();
    }

    public function getNodes(): ?StringArray
    {
        return $this->nodes;
    }

    public function setNodes(null|StringArray|array $nodes): void
    {
        $this->nodes = is_array($nodes) ? StringArray::fromArray($nodes) : $nodes;
    }

    public function getAuthentication(): ?ElasticSearchAuthentication
    {
        return $this->authentication;
    }

    public function setAuthentication(?ElasticSearchAuthentication $authentication): void
    {
        $this->authentication = $authentication;
    }

    public function isEnableCompatibilityMode(): bool
    {
        return $this->enableCompatibilityMode;
    }

    public function setEnableCompatibilityMode(bool $enableCompatibilityMode): void
    {
        $this->enableCompatibilityMode = $enableCompatibilityMode;
    }
}
