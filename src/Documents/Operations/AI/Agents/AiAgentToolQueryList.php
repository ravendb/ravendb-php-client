<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Type\TypedList;

class AiAgentToolQueryList extends TypedList
{
    public function __construct()
    {
        parent::__construct(AiAgentToolQuery::class);
    }
}
