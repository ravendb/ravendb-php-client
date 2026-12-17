<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AiAgentChatTrimmingConfiguration
{
    #[SerializedName("Tokens")]
    private ?AiAgentSummarizationByTokens $tokens = null;

    #[SerializedName("Truncate")]
    private ?AiAgentTruncateChat $truncate = null;

    #[SerializedName("History")]
    private ?AiAgentHistoryConfiguration $history = null;

    public function __construct(
        ?AiAgentSummarizationByTokens $tokens = null,
        ?AiAgentHistoryConfiguration $history = null,
        ?AiAgentTruncateChat $truncate = null
    ) {
        $this->tokens = $tokens;
        $this->history = $history;
        $this->truncate = $truncate;
    }

    public function getTokens(): ?AiAgentSummarizationByTokens
    {
        return $this->tokens;
    }

    public function setTokens(?AiAgentSummarizationByTokens $tokens): void
    {
        $this->tokens = $tokens;
    }

    public function getTruncate(): ?AiAgentTruncateChat
    {
        return $this->truncate;
    }

    public function setTruncate(?AiAgentTruncateChat $truncate): void
    {
        $this->truncate = $truncate;
    }

    public function getHistory(): ?AiAgentHistoryConfiguration
    {
        return $this->history;
    }

    public function setHistory(?AiAgentHistoryConfiguration $history): void
    {
        $this->history = $history;
    }
}
