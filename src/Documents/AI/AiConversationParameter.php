<?php

namespace RavenDB\Documents\AI;

class AiConversationParameter
{
    private mixed $value;
    private bool $sendToModel;

    public function __construct(mixed $value = null, bool $sendToModel = true)
    {
        $this->value = $value;
        $this->sendToModel = $sendToModel;
    }

    public function getValue(): mixed
    {
        return $this->value;
    }

    public function setValue(mixed $value): void
    {
        $this->value = $value;
    }

    public function isSendToModel(): bool
    {
        return $this->sendToModel;
    }

    public function setSendToModel(bool $sendToModel): void
    {
        $this->sendToModel = $sendToModel;
    }

    public function toJson(): array
    {
        return [
            "Value" => $this->value,
            "SendToModel" => $this->sendToModel,
        ];
    }
}
