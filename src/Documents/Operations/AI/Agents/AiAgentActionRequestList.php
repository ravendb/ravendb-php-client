<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Type\TypedList;

class AiAgentActionRequestList extends TypedList
{
    public function __construct()
    {
        parent::__construct(AiAgentActionRequest::class);
    }
}
