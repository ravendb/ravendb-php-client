<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AiAgentTruncateChat
{
    #[SerializedName("MessagesLengthBeforeTruncate")]
    private int $messagesLengthBeforeTruncate = 500;

    #[SerializedName("MessagesLengthAfterTruncate")]
    private int $messagesLengthAfterTruncate = 250;

    public function getMessagesLengthBeforeTruncate(): int
    {
        return $this->messagesLengthBeforeTruncate;
    }

    public function setMessagesLengthBeforeTruncate(int $messagesLengthBeforeTruncate): void
    {
        $this->messagesLengthBeforeTruncate = $messagesLengthBeforeTruncate;
    }

    public function getMessagesLengthAfterTruncate(): int
    {
        return $this->messagesLengthAfterTruncate;
    }

    public function setMessagesLengthAfterTruncate(int $messagesLengthAfterTruncate): void
    {
        $this->messagesLengthAfterTruncate = $messagesLengthAfterTruncate;
    }
}
