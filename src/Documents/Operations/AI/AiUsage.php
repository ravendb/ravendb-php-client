<?php

namespace RavenDB\Documents\Operations\AI;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AiUsage
{
    #[SerializedName("PromptTokens")]
    private int $promptTokens = 0;

    #[SerializedName("CompletionTokens")]
    private int $completionTokens = 0;

    #[SerializedName("TotalTokens")]
    private int $totalTokens = 0;

    #[SerializedName("CachedTokens")]
    private int $cachedTokens = 0;

    #[SerializedName("ReasoningTokens")]
    private int $reasoningTokens = 0;

    public function getPromptTokens(): int
    {
        return $this->promptTokens;
    }

    public function setPromptTokens(int $promptTokens): void
    {
        $this->promptTokens = $promptTokens;
    }

    public function getCompletionTokens(): int
    {
        return $this->completionTokens;
    }

    public function setCompletionTokens(int $completionTokens): void
    {
        $this->completionTokens = $completionTokens;
    }

    public function getTotalTokens(): int
    {
        return $this->totalTokens;
    }

    public function setTotalTokens(int $totalTokens): void
    {
        $this->totalTokens = $totalTokens;
    }

    public function getCachedTokens(): int
    {
        return $this->cachedTokens;
    }

    public function setCachedTokens(int $cachedTokens): void
    {
        $this->cachedTokens = $cachedTokens;
    }

    public function getReasoningTokens(): int
    {
        return $this->reasoningTokens;
    }

    public function setReasoningTokens(int $reasoningTokens): void
    {
        $this->reasoningTokens = $reasoningTokens;
    }
}
