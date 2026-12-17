<?php

namespace RavenDB\Documents\AI;

class AiConversationParameterOptions
{
    private bool $sendToModel;

    public function __construct(bool $sendToModel = true)
    {
        $this->sendToModel = $sendToModel;
    }

    public function isSendToModel(): bool
    {
        return $this->sendToModel;
    }

    public function setSendToModel(bool $sendToModel): void
    {
        $this->sendToModel = $sendToModel;
    }
}
