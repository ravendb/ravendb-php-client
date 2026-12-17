<?php

namespace RavenDB\Documents\Operations\AI;

use RavenDB\Type\TypedList;

class EmbeddingPathConfigurationList extends TypedList
{
    public function __construct()
    {
        parent::__construct(EmbeddingPathConfiguration::class);
    }
}
