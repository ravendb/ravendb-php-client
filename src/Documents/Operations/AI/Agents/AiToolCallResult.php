<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AiToolCallResult
{
    #[SerializedName("Id")]
    private ?string $id = null;

    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("Arguments")]
    private ?string $arguments = null;

    #[SerializedName("Result")]
    private ?string $result = null;

    #[SerializedName("SubConversationId")]
    private ?string $subConversationId = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getArguments(): ?string
    {
        return $this->arguments;
    }

    public function setArguments(?string $arguments): void
    {
        $this->arguments = $arguments;
    }

    public function getResult(): ?string
    {
        return $this->result;
    }

    public function setResult(?string $result): void
    {
        $this->result = $result;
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
