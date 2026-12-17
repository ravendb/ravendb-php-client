<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AiAgentToolQueryOptions
{
    #[SerializedName("AllowModelQueries")]
    private ?bool $allowModelQueries = null;

    #[SerializedName("AddToInitialContext")]
    private ?bool $addToInitialContext = null;

    public function getAllowModelQueries(): ?bool
    {
        return $this->allowModelQueries;
    }

    public function setAllowModelQueries(?bool $allowModelQueries): void
    {
        $this->allowModelQueries = $allowModelQueries;
    }

    public function getAddToInitialContext(): ?bool
    {
        return $this->addToInitialContext;
    }

    public function setAddToInitialContext(?bool $addToInitialContext): void
    {
        $this->addToInitialContext = $addToInitialContext;
    }
}
