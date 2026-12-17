<?php

namespace RavenDB\Documents\AI;

use RavenDB\Exceptions\IllegalArgumentException;
use stdClass;

class AiConversationCreationOptions
{
    /** @var array<string, AiConversationParameter>|null */
    private ?array $parameters = null;
    private ?int $expirationInSec = null;
    private ?int $maxModelIterationsPerCall = null;

    /**
     * @param array<string, AiConversationParameter|mixed>|null $parameters
     */
    public function __construct(?array $parameters = null)
    {
        if ($parameters === null) {
            return;
        }

        $this->parameters = [];
        foreach ($parameters as $name => $value) {
            $this->parameters[$name] = $value instanceof AiConversationParameter ? $value : new AiConversationParameter($value);
        }
    }

    public function addParameter(string $name, mixed $value, ?AiConversationParameterOptions $options = null): AiConversationCreationOptions
    {
        if ($this->parameters !== null && array_key_exists($name, $this->parameters)) {
            throw new IllegalArgumentException("An item with the same key has already been added. Key: " . $name);
        }

        $this->parameters[$name] = new AiConversationParameter($value, $options?->isSendToModel() ?? true);
        return $this;
    }

    /**
     * @return array<string, AiConversationParameter>|null
     */
    public function getParameters(): ?array
    {
        return $this->parameters;
    }

    public function setParameters(?array $parameters): void
    {
        $this->parameters = $parameters;
    }

    public function getExpirationInSec(): ?int
    {
        return $this->expirationInSec;
    }

    public function setExpirationInSec(?int $expirationInSec): void
    {
        $this->expirationInSec = $expirationInSec;
    }

    public function getMaxModelIterationsPerCall(): ?int
    {
        return $this->maxModelIterationsPerCall;
    }

    public function setMaxModelIterationsPerCall(?int $maxModelIterationsPerCall): void
    {
        $this->maxModelIterationsPerCall = $maxModelIterationsPerCall;
    }

    public function toJson(): array
    {
        $parameters = null;
        if ($this->parameters !== null) {
            $parameters = [];
            foreach ($this->parameters as $name => $parameter) {
                $parameters[$name] = $parameter->toJson();
            }
        }

        return [
            "ExpirationInSec" => $this->expirationInSec,
            "MaxModelIterationsPerCall" => $this->maxModelIterationsPerCall,
            "Parameters" => $parameters === [] ? new stdClass() : $parameters,
        ];
    }
}
