<?php

namespace RavenDB\Documents\Operations\AI;

use RavenDB\Type\TypedMap;

class AiConnectionStringMap extends TypedMap
{
    public function __construct()
    {
        parent::__construct(AiConnectionString::class);
    }
}
