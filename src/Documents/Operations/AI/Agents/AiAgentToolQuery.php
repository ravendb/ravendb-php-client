<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Exceptions\IllegalArgumentException;
use Symfony\Component\Serializer\Attribute\SerializedName;

class AiAgentToolQuery
{
    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("Description")]
    private ?string $description = null;

    #[SerializedName("Query")]
    private ?string $query = null;

    #[SerializedName("ParametersSampleObject")]
    private ?string $parametersSampleObject = null;

    #[SerializedName("ParametersSchema")]
    private ?string $parametersSchema = null;

    #[SerializedName("Strict")]
    private bool $strict = false;

    #[SerializedName("Options")]
    private ?AiAgentToolQueryOptions $options = null;

    public function __construct(?string $name = null, ?string $description = null, ?string $query = null)
    {
        if ($name === null && $description === null && $query === null) {
            return;
        }

        foreach (["Name" => $name, "Description" => $description, "Query" => $query] as $argument => $value) {
            if ($value === null || $value === '') {
                throw new IllegalArgumentException($argument . " cannot be null or empty");
            }
        }

        $this->name = $name;
        $this->description = $description;
        $this->query = $query;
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

    public function getQuery(): ?string
    {
        return $this->query;
    }

    public function setQuery(?string $query): void
    {
        $this->query = $query;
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

    public function getOptions(): ?AiAgentToolQueryOptions
    {
        return $this->options;
    }

    public function setOptions(?AiAgentToolQueryOptions $options): void
    {
        $this->options = $options;
    }
}
