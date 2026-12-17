<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Type\TypedList;

class AiToolCallResultList extends TypedList
{
    public function __construct()
    {
        parent::__construct(AiToolCallResult::class);
    }
}
