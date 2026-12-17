<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Type\TypedList;

class AiAgentToolActionList extends TypedList
{
    public function __construct()
    {
        parent::__construct(AiAgentToolAction::class);
    }
}
