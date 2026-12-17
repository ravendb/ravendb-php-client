<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AiAgentSummarizationByTokens
{
    #[SerializedName("SummarizationTaskBeginningPrompt")]
    private ?string $summarizationTaskBeginningPrompt = null;

    #[SerializedName("SummarizationTaskEndPrompt")]
    private ?string $summarizationTaskEndPrompt = null;

    #[SerializedName("ResultPrefix")]
    private ?string $resultPrefix = null;

    #[SerializedName("MaxTokensBeforeSummarization")]
    private ?int $maxTokensBeforeSummarization = null;

    #[SerializedName("MaxTokensAfterSummarization")]
    private ?int $maxTokensAfterSummarization = null;

    public function getSummarizationTaskBeginningPrompt(): ?string
    {
        return $this->summarizationTaskBeginningPrompt;
    }

    public function setSummarizationTaskBeginningPrompt(?string $summarizationTaskBeginningPrompt): void
    {
        $this->summarizationTaskBeginningPrompt = $summarizationTaskBeginningPrompt;
    }

    public function getSummarizationTaskEndPrompt(): ?string
    {
        return $this->summarizationTaskEndPrompt;
    }

    public function setSummarizationTaskEndPrompt(?string $summarizationTaskEndPrompt): void
    {
        $this->summarizationTaskEndPrompt = $summarizationTaskEndPrompt;
    }

    public function getResultPrefix(): ?string
    {
        return $this->resultPrefix;
    }

    public function setResultPrefix(?string $resultPrefix): void
    {
        $this->resultPrefix = $resultPrefix;
    }

    public function getMaxTokensBeforeSummarization(): ?int
    {
        return $this->maxTokensBeforeSummarization;
    }

    public function setMaxTokensBeforeSummarization(?int $maxTokensBeforeSummarization): void
    {
        $this->maxTokensBeforeSummarization = $maxTokensBeforeSummarization;
    }

    public function getMaxTokensAfterSummarization(): ?int
    {
        return $this->maxTokensAfterSummarization;
    }

    public function setMaxTokensAfterSummarization(?int $maxTokensAfterSummarization): void
    {
        $this->maxTokensAfterSummarization = $maxTokensAfterSummarization;
    }
}
