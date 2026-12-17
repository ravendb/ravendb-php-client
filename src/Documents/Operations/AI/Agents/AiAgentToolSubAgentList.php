<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Type\TypedList;

class AiAgentToolSubAgentList extends TypedList
{
    public function __construct()
    {
        parent::__construct(AiAgentToolSubAgent::class);
    }
}
