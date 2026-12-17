<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Type\TypedList;

class AiAgentParameterList extends TypedList
{
    public function __construct()
    {
        parent::__construct(AiAgentParameter::class);
    }
}
