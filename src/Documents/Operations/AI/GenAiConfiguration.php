<?php

namespace RavenDB\Documents\Operations\AI;

use RavenDB\Documents\Operations\AI\Agents\AiAgentToolQueryList;
use RavenDB\Documents\Operations\Etl\EtlType;
use RavenDB\Documents\Operations\Etl\Transformation;
use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

class GenAiConfiguration extends AbstractAiIntegrationConfiguration
{
    private const TRANSFORMATION_NAME = "GenAi-transform-script";
    private const DEFAULT_MAX_CONCURRENCY = 4;

    #[SerializedName("GenAiTransformation")]
    private ?GenAiTransformation $genAiTransformation = null;

    #[SerializedName("Prompt")]
    private ?string $prompt = null;

    #[SerializedName("JsonSchema")]
    private ?string $jsonSchema = null;

    #[SerializedName("SampleObject")]
    private ?string $sampleObject = null;

    #[SerializedName("UpdateScript")]
    private ?string $updateScript = null;

    #[SerializedName("MaxConcurrency")]
    private int $maxConcurrency = self::DEFAULT_MAX_CONCURRENCY;

    #[SerializedName("Queries")]
    private ?AiAgentToolQueryList $queries = null;

    #[SerializedName("EnableTracing")]
    private bool $enableTracing = false;

    #[SerializedName("ExpirationInSec")]
    private ?int $expirationInSec = null;

    #[SerializedName("Version")]
    private ?int $version = null;

    public function __construct()
    {
        parent::__construct();
        $this->queries = new AiAgentToolQueryList();
    }

    #[SerializedName("EtlType")]
    public function getEtlType(): EtlType
    {
        return EtlType::genAi();
    }

    #[Ignore]
    public function getTransformationName(): string
    {
        return self::TRANSFORMATION_NAME;
    }

    protected function createTransformation(): Transformation
    {
        $transformation = new Transformation();
        $transformation->setName(self::TRANSFORMATION_NAME);
        $transformation->setCollections([$this->getCollection()]);
        $transformation->setScript($this->genAiTransformation?->getScript());
        return $transformation;
    }

    public function validate(?array &$errors = null, bool $validateName = true, bool $validateIdentifier = true): bool
    {
        $errors = [];

        $this->validateCommon($errors, "GenAi", $validateName, $validateIdentifier);
        $this->assertConnectionModelType($errors, AiModelType::chat(), "GenAI");

        if ($this->genAiTransformation === null) {
            $errors[] = "GenAiTransformation must be specified";
        } elseif (!$this->genAiTransformation->validateScript($error)) {
            $errors[] = $error;
        }

        if (!$this->isTestMode()) {
            if (empty($this->prompt)) {
                $errors[] = "Prompt must be provided";
            }

            if (empty($this->jsonSchema) && empty($this->sampleObject)) {
                $errors[] = "You must provide either a JSON schema or a sample object";
            }

            if (empty($this->updateScript)) {
                $errors[] = "You must provide an update function";
            }
        }

        return count($errors) == 0;
    }

    public function getGenAiTransformation(): ?GenAiTransformation
    {
        return $this->genAiTransformation;
    }

    public function setGenAiTransformation(?GenAiTransformation $genAiTransformation): void
    {
        $this->genAiTransformation = $genAiTransformation;
    }

    public function getPrompt(): ?string
    {
        return $this->prompt;
    }

    public function setPrompt(?string $prompt): void
    {
        $this->prompt = $prompt;
    }

    public function getJsonSchema(): ?string
    {
        return $this->jsonSchema;
    }

    public function setJsonSchema(?string $jsonSchema): void
    {
        $this->jsonSchema = $jsonSchema;
    }

    public function getSampleObject(): ?string
    {
        return $this->sampleObject;
    }

    public function setSampleObject(?string $sampleObject): void
    {
        $this->sampleObject = $sampleObject;
    }

    public function getUpdateScript(): ?string
    {
        return $this->updateScript;
    }

    public function setUpdateScript(?string $updateScript): void
    {
        $this->updateScript = $updateScript;
    }

    public function getMaxConcurrency(): int
    {
        return $this->maxConcurrency;
    }

    public function setMaxConcurrency(int $maxConcurrency): void
    {
        $this->maxConcurrency = $maxConcurrency;
    }

    public function getQueries(): ?AiAgentToolQueryList
    {
        return $this->queries;
    }

    public function setQueries(null|AiAgentToolQueryList|array $queries): void
    {
        $this->queries = is_array($queries) ? AiAgentToolQueryList::fromArray($queries) : $queries;
    }

    public function isEnableTracing(): bool
    {
        return $this->enableTracing;
    }

    public function setEnableTracing(bool $enableTracing): void
    {
        $this->enableTracing = $enableTracing;
    }

    public function getExpirationInSec(): ?int
    {
        return $this->expirationInSec;
    }

    public function setExpirationInSec(?int $expirationInSec): void
    {
        $this->expirationInSec = $expirationInSec;
    }

    public function getVersion(): ?int
    {
        return $this->version;
    }

    public function setVersion(?int $version): void
    {
        $this->version = $version;
    }
}
