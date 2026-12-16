<?php

namespace RavenDB\Documents\Operations\Etl\ElasticSearch;

use RavenDB\Type\TypedMap;

class ElasticSearchConnectionStringMap extends TypedMap
{
    public function __construct()
    {
        parent::__construct(ElasticSearchConnectionString::class);
    }
}
