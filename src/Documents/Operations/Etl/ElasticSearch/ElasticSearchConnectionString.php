<?php

namespace RavenDB\Documents\Operations\Etl\ElasticSearch;

use RavenDB\Documents\Operations\Etl\ElasticSearch\Authentication\ElasticSearchAuthentication;
use RavenDB\ServerWide\ConnectionStringType;
use RavenDB\Type\StringArray;
use Symfony\Component\Serializer\Attribute\SerializedName;

class ElasticSearchConnectionString
{
    #[SerializedName("Nodes")]
    private ?StringArray $nodes = null;

    #[SerializedName("Authentication")]
    private ?ElasticSearchAuthentication $authentication = null;

    #[SerializedName("Type")]
    public function getType(): ConnectionStringType
    {
        return ConnectionStringType::elasticSearch();
    }

    public function getNodes(): ?StringArray
    {
        return $this->nodes;
    }

    public function setNodes(?StringArray $nodes): void
    {
        $this->nodes = $nodes;
    }

    public function getAuthentication(): ?ElasticSearchAuthentication
    {
        return $this->authentication;
    }

    public function setAuthentication(?ElasticSearchAuthentication $authentication): void
    {
        $this->authentication = $authentication;
    }
}
