<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Exceptions\IllegalArgumentException;
use Symfony\Component\Serializer\Attribute\SerializedName;

class AiAgentToolAction
{
    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("Description")]
    private ?string $description = null;

    #[SerializedName("ParametersSampleObject")]
    private ?string $parametersSampleObject = null;

    #[SerializedName("ParametersSchema")]
    private ?string $parametersSchema = null;

    #[SerializedName("Strict")]
    private bool $strict = false;

    public function __construct(?string $name = null, ?string $description = null)
    {
        if ($name === null && $description === null) {
            return;
        }

        foreach (["name" => $name, "description" => $description] as $argument => $value) {
            if ($value === null || $value === '') {
                throw new IllegalArgumentException($argument . " cannot be null or empty");
            }
        }

        $this->name = $name;
        $this->description = $description;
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

    public function getParametersSampleObject(): ?string
    {
        return $this->parametersSampleObject;
    }

    public function setParametersSampleObject(?string $parametersSampleObject): void
    {
        $this->parametersSampleObject = $parametersSampleObject;
    }

    public function getParametersSchema(): ?string
    {
        return $this->parametersSchema;
    }

    public function setParametersSchema(?string $parametersSchema): void
    {
        $this->parametersSchema = $parametersSchema;
    }

    public function isStrict(): bool
    {
        return $this->strict;
    }

    public function setStrict(bool $strict): void
    {
        $this->strict = $strict;
    }
}
