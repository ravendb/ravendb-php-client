<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AiAgentActionRequest
{
    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("ToolId")]
    private ?string $toolId = null;

    #[SerializedName("Arguments")]
    private ?string $arguments = null;

    #[SerializedName("Type")]
    private ?AiAgentActionRequestType $type = null;

    #[SerializedName("SubConversationId")]
    private ?string $subConversationId = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getToolId(): ?string
    {
        return $this->toolId;
    }

    public function setToolId(?string $toolId): void
    {
        $this->toolId = $toolId;
    }

    public function getArguments(): ?string
    {
        return $this->arguments;
    }

    public function setArguments(?string $arguments): void
    {
        $this->arguments = $arguments;
    }

    public function getType(): ?AiAgentActionRequestType
    {
        return $this->type;
    }

    public function setType(?AiAgentActionRequestType $type): void
    {
        $this->type = $type;
    }

    public function getSubConversationId(): ?string
    {
        return $this->subConversationId;
    }

    public function setSubConversationId(?string $subConversationId): void
    {
        $this->subConversationId = $subConversationId;
    }
}
