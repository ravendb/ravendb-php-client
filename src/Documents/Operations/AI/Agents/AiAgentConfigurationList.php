<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Type\TypedList;

class AiAgentConfigurationList extends TypedList
{
    public function __construct()
    {
        parent::__construct(AiAgentConfiguration::class);
    }
}
