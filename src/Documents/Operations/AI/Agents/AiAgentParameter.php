<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Exceptions\IllegalArgumentException;
use Symfony\Component\Serializer\Attribute\SerializedName;

class AiAgentParameter
{
    #[SerializedName("SendToModel")]
    private ?bool $sendToModel = null;

    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("Description")]
    private ?string $description = null;

    #[SerializedName("Policy")]
    private ?AiAgentParameterPolicy $policy = null;

    #[SerializedName("Type")]
    private ?AiAgentParameterValueType $type = null;

    public function __construct(
        ?string $name = null,
        ?string $description = null,
        ?bool $sendToModel = null,
        ?AiAgentParameterPolicy $policy = null,
        ?AiAgentParameterValueType $type = null
    ) {
        $this->policy = $policy ?? AiAgentParameterPolicy::default();
        $this->type = $type ?? AiAgentParameterValueType::default();
        $this->sendToModel = $sendToModel;

        if ($name === null && $description === null) {
            return;
        }

        if ($name === null || $name === '') {
            throw new IllegalArgumentException("name cannot be null or empty");
        }
        if ($description === '') {
            throw new IllegalArgumentException("description cannot be empty");
        }

        $this->name = $name;
        $this->description = $description;
    }

    public function isSendToModel(): ?bool
    {
        return $this->sendToModel;
    }

    public function setSendToModel(?bool $sendToModel): void
    {
        $this->sendToModel = $sendToModel;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function getPolicy(): ?AiAgentParameterPolicy
    {
        return $this->policy;
    }

    public function setPolicy(?AiAgentParameterPolicy $policy): void
    {
        $this->policy = $policy;
    }

    public function getType(): ?AiAgentParameterValueType
    {
        return $this->type;
    }

    public function setType(?AiAgentParameterValueType $type): void
    {
        $this->type = $type;
    }
}
