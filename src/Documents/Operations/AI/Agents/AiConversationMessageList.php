<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Type\TypedList;

class AiConversationMessageList extends TypedList
{
    public function __construct()
    {
        parent::__construct(AiConversationMessage::class);
    }
}
