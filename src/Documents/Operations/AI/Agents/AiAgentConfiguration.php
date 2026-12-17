<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Exceptions\IllegalArgumentException;
use Symfony\Component\Serializer\Attribute\SerializedName;

class AiAgentConfiguration
{
    #[SerializedName("Identifier")]
    private ?string $identifier = null;

    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("ConnectionStringName")]
    private ?string $connectionStringName = null;

    #[SerializedName("SystemPrompt")]
    private ?string $systemPrompt = null;

    #[SerializedName("SampleObject")]
    private ?string $sampleObject = null;

    #[SerializedName("OutputSchema")]
    private ?string $outputSchema = null;

    #[SerializedName("Queries")]
    private ?AiAgentToolQueryList $queries = null;

    #[SerializedName("Actions")]
    private ?AiAgentToolActionList $actions = null;

    #[SerializedName("SubAgents")]
    private ?AiAgentToolSubAgentList $subAgents = null;

    #[SerializedName("Parameters")]
    private ?AiAgentParameterList $parameters = null;

    #[SerializedName("ChatTrimming")]
    private ?AiAgentChatTrimmingConfiguration $chatTrimming = null;

    #[SerializedName("MaxModelIterationsPerCall")]
    private ?int $maxModelIterationsPerCall = null;

    #[SerializedName("Disabled")]
    private bool $disabled = false;

    public function __construct(?string $name = null, ?string $connectionStringName = null, ?string $systemPrompt = null)
    {
        $this->queries = new AiAgentToolQueryList();
        $this->actions = new AiAgentToolActionList();
        $this->subAgents = new AiAgentToolSubAgentList();
        $this->parameters = new AiAgentParameterList();
        $this->chatTrimming = new AiAgentChatTrimmingConfiguration(new AiAgentSummarizationByTokens());

        if ($name === null && $connectionStringName === null && $systemPrompt === null) {
            return;
        }

        foreach (["name" => $name, "connectionStringName" => $connectionStringName, "systemPrompt" => $systemPrompt] as $argument => $value) {
            if ($value === null || $value === '') {
                throw new IllegalArgumentException($argument . " cannot be null or empty");
            }
        }

        $this->name = $name;
        $this->connectionStringName = $connectionStringName;
        $this->systemPrompt = $systemPrompt;
    }

    public function getIdentifier(): ?string
    {
        return $this->identifier;
    }

    public function setIdentifier(?string $identifier): void
    {
        $this->identifier = $identifier;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getConnectionStringName(): ?string
    {
        return $this->connectionStringName;
    }

    public function setConnectionStringName(?string $connectionStringName): void
    {
        $this->connectionStringName = $connectionStringName;
    }

    public function getSystemPrompt(): ?string
    {
        return $this->systemPrompt;
    }

    public function setSystemPrompt(?string $systemPrompt): void
    {
        $this->systemPrompt = $systemPrompt;
    }

    public function getSampleObject(): ?string
    {
        return $this->sampleObject;
    }

    public function setSampleObject(?string $sampleObject): void
    {
        $this->sampleObject = $sampleObject;
    }

    public function getOutputSchema(): ?string
    {
        return $this->outputSchema;
    }

    public function setOutputSchema(?string $outputSchema): void
    {
        $this->outputSchema = $outputSchema;
    }

    public function getQueries(): ?AiAgentToolQueryList
    {
        return $this->queries;
    }

    public function setQueries(null|AiAgentToolQueryList|array $queries): void
    {
        $this->queries = is_array($queries) ? AiAgentToolQueryList::fromArray($queries) : $queries;
    }

    public function getActions(): ?AiAgentToolActionList
    {
        return $this->actions;
    }

    public function setActions(null|AiAgentToolActionList|array $actions): void
    {
        $this->actions = is_array($actions) ? AiAgentToolActionList::fromArray($actions) : $actions;
    }

    public function getSubAgents(): ?AiAgentToolSubAgentList
    {
        return $this->subAgents;
    }

    public function setSubAgents(null|AiAgentToolSubAgentList|array $subAgents): void
    {
        $this->subAgents = is_array($subAgents) ? AiAgentToolSubAgentList::fromArray($subAgents) : $subAgents;
    }

    public function getParameters(): ?AiAgentParameterList
    {
        return $this->parameters;
    }

    public function setParameters(null|AiAgentParameterList|array $parameters): void
    {
        $this->parameters = is_array($parameters) ? AiAgentParameterList::fromArray($parameters) : $parameters;
    }

    public function getChatTrimming(): ?AiAgentChatTrimmingConfiguration
    {
        return $this->chatTrimming;
    }

    public function setChatTrimming(?AiAgentChatTrimmingConfiguration $chatTrimming): void
    {
        $this->chatTrimming = $chatTrimming;
    }

    public function getMaxModelIterationsPerCall(): ?int
    {
        return $this->maxModelIterationsPerCall;
    }

    public function setMaxModelIterationsPerCall(?int $maxModelIterationsPerCall): void
    {
        $this->maxModelIterationsPerCall = $maxModelIterationsPerCall;
    }

    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    public function setDisabled(bool $disabled): void
    {
        $this->disabled = $disabled;
    }
}
