<?php

namespace RavenDB\Documents\Operations\AI;

use RavenDB\Documents\Indexes\Vector\VectorEmbeddingType;
use RavenDB\Documents\Operations\Etl\EtlType;
use RavenDB\Documents\Operations\Etl\Transformation;
use RavenDB\Type\Duration;
use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

class EmbeddingsGenerationConfiguration extends AbstractAiIntegrationConfiguration
{
    private const PATHS_TRANSFORMATION_NAME = "embeddings-from-paths";
    private const SCRIPT_TRANSFORMATION_NAME = "embeddings-transform-script";

    #[SerializedName("EmbeddingsPathConfigurations")]
    private ?EmbeddingPathConfigurationList $embeddingsPathConfigurations = null;

    #[SerializedName("EmbeddingsTransformation")]
    private ?EmbeddingsTransformation $embeddingsTransformation = null;

    #[SerializedName("Quantization")]
    private ?VectorEmbeddingType $quantization = null;

    #[SerializedName("ChunkingOptionsForQuerying")]
    private ?ChunkingOptions $chunkingOptionsForQuerying = null;

    #[SerializedName("EmbeddingsCacheExpiration")]
    private ?Duration $embeddingsCacheExpiration = null;

    #[SerializedName("EmbeddingsCacheForQueryingExpiration")]
    private ?Duration $embeddingsCacheForQueryingExpiration = null;

    #[SerializedName("StoreChunkText")]
    private bool $storeChunkText = false;

    public function __construct()
    {
        parent::__construct();
        $this->quantization = VectorEmbeddingType::single();
        $this->embeddingsCacheExpiration = Duration::ofDays(90);
        $this->embeddingsCacheForQueryingExpiration = Duration::ofDays(14);
    }

    #[SerializedName("EtlType")]
    public function getEtlType(): EtlType
    {
        return EtlType::embeddingsGeneration();
    }

    #[Ignore]
    public function getTransformationName(): string
    {
        return $this->embeddingsTransformation === null ? self::PATHS_TRANSFORMATION_NAME : self::SCRIPT_TRANSFORMATION_NAME;
    }

    protected function createTransformation(): Transformation
    {
        $transformation = new Transformation();
        $transformation->setName($this->getTransformationName());
        $transformation->setCollections([$this->getCollection()]);
        $transformation->setScript($this->embeddingsTransformation?->getScript());
        return $transformation;
    }

    public function validate(?array &$errors = null, bool $validateName = true, bool $validateIdentifier = true): bool
    {
        $errors = [];

        $this->validateCommon($errors, "Embeddings Generation", $validateName, $validateIdentifier);
        $this->assertConnectionModelType($errors, AiModelType::textEmbeddings(), "Embeddings Generation");

        $hasPaths = $this->embeddingsPathConfigurations !== null && count($this->embeddingsPathConfigurations) > 0;
        if (!$hasPaths && empty($this->embeddingsTransformation?->getScript())) {
            $errors[] = "Configuration must have either EmbeddingsPathConfigurations or EmbeddingsTransformation script specified";
        }

        foreach ($this->embeddingsPathConfigurations ?? [] as $pathConfiguration) {
            if ($pathConfiguration->getChunkingOptions() !== null) {
                $pathConfiguration->getChunkingOptions()->validate($pathConfiguration->getPath() ?? '', $errors);
            } else {
                $errors[] = "Path '" . $pathConfiguration->getPath() . "': ChunkingOptions must be provided.";
            }
        }

        $this->embeddingsTransformation?->validate($errors);

        if ($this->quantization?->isText()) {
            $errors[] = "Quantization cannot be Text";
        }

        if ($this->chunkingOptionsForQuerying === null) {
            $errors[] = "ChunkingOptionsForQuerying must be provided.";
        } else {
            if ($this->chunkingOptionsForQuerying->getMaxTokensPerChunk() <= 0) {
                $errors[] = "ChunkingOptionsForQuerying must be specified with MaxTokensPerChunk greater than 0.";
            }

            if ($this->chunkingOptionsForQuerying->getOverlapTokens() < 0) {
                $errors[] = "ChunkingOptionsForQuerying must be specified with OverlapTokens greater than, or equal to 0.";
            }
        }

        return count($errors) == 0;
    }

    public function getEmbeddingsPathConfigurations(): ?EmbeddingPathConfigurationList
    {
        return $this->embeddingsPathConfigurations;
    }

    public function setEmbeddingsPathConfigurations(null|EmbeddingPathConfigurationList|array $embeddingsPathConfigurations): void
    {
        $this->embeddingsPathConfigurations = is_array($embeddingsPathConfigurations)
            ? EmbeddingPathConfigurationList::fromArray($embeddingsPathConfigurations)
            : $embeddingsPathConfigurations;
    }

    public function getEmbeddingsTransformation(): ?EmbeddingsTransformation
    {
        return $this->embeddingsTransformation;
    }

    public function setEmbeddingsTransformation(?EmbeddingsTransformation $embeddingsTransformation): void
    {
        $this->embeddingsTransformation = $embeddingsTransformation;
    }

    public function getQuantization(): ?VectorEmbeddingType
    {
        return $this->quantization;
    }

    public function setQuantization(?VectorEmbeddingType $quantization): void
    {
        $this->quantization = $quantization;
    }

    public function getChunkingOptionsForQuerying(): ?ChunkingOptions
    {
        return $this->chunkingOptionsForQuerying;
    }

    public function setChunkingOptionsForQuerying(?ChunkingOptions $chunkingOptionsForQuerying): void
    {
        $this->chunkingOptionsForQuerying = $chunkingOptionsForQuerying;
    }

    public function getEmbeddingsCacheExpiration(): ?Duration
    {
        return $this->embeddingsCacheExpiration;
    }

    public function setEmbeddingsCacheExpiration(?Duration $embeddingsCacheExpiration): void
    {
        $this->embeddingsCacheExpiration = $embeddingsCacheExpiration;
    }

    public function getEmbeddingsCacheForQueryingExpiration(): ?Duration
    {
        return $this->embeddingsCacheForQueryingExpiration;
    }

    public function setEmbeddingsCacheForQueryingExpiration(?Duration $embeddingsCacheForQueryingExpiration): void
    {
        $this->embeddingsCacheForQueryingExpiration = $embeddingsCacheForQueryingExpiration;
    }

    public function isStoreChunkText(): bool
    {
        return $this->storeChunkText;
    }

    public function setStoreChunkText(bool $storeChunkText): void
    {
        $this->storeChunkText = $storeChunkText;
    }
}
