<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AiAgentToolSubAgent
{
    #[SerializedName("Identifier")]
    private ?string $identifier = null;

    #[SerializedName("Description")]
    private ?string $description = null;

    public function __construct(?string $identifier = null, ?string $description = null)
    {
        $this->identifier = $identifier;
        $this->description = $description;
    }

    public function getIdentifier(): ?string
    {
        return $this->identifier;
    }

    public function setIdentifier(?string $identifier): void
    {
        $this->identifier = $identifier;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }
}
