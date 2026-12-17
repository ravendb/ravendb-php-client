<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Exceptions\IllegalArgumentException;
use Symfony\Component\Serializer\Attribute\SerializedName;

class AiAgentArtificialActionResponse
{
    #[SerializedName("ToolId")]
    private ?string $toolId = null;

    #[SerializedName("Content")]
    private ?string $content = null;

    public function __construct(?string $toolId = null, ?string $content = null)
    {
        $this->toolId = $toolId;
        $this->content = $content;
    }

    public function validate(): void
    {
        if (trim($this->toolId ?? '') === '') {
            throw new IllegalArgumentException("ToolId");
        }
        if (trim($this->content ?? '') === '') {
            throw new IllegalArgumentException("Content");
        }
    }

    public function getToolId(): ?string
    {
        return $this->toolId;
    }

    public function setToolId(?string $toolId): void
    {
        $this->toolId = $toolId;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(?string $content): void
    {
        $this->content = $content;
    }
}
