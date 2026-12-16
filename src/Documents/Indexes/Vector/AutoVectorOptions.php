<?php

namespace RavenDB\Documents\Indexes\Vector;

use RavenDB\Exceptions\IllegalStateException;
use Symfony\Component\Serializer\Attribute\SerializedName;

class AutoVectorOptions extends VectorOptions
{
    #[SerializedName("SourceFieldName")]
    private ?string $sourceFieldName = null;

    #[SerializedName("EmbeddingsGenerationTaskIdentifier")]
    private ?string $embeddingsGenerationTaskIdentifier = null;

    public function __construct(?AutoVectorOptions $options = null)
    {
        parent::__construct($options);

        if ($options !== null) {
            $this->sourceFieldName = $options->sourceFieldName;
            $this->embeddingsGenerationTaskIdentifier = $options->embeddingsGenerationTaskIdentifier;
        }
    }

    public function getSourceFieldName(): ?string
    {
        return $this->sourceFieldName;
    }

    public function setSourceFieldName(?string $sourceFieldName): void
    {
        $this->sourceFieldName = $sourceFieldName;
    }

    public function getEmbeddingsGenerationTaskIdentifier(): ?string
    {
        return $this->embeddingsGenerationTaskIdentifier;
    }

    public function setEmbeddingsGenerationTaskIdentifier(?string $embeddingsGenerationTaskIdentifier): void
    {
        $this->embeddingsGenerationTaskIdentifier = $embeddingsGenerationTaskIdentifier;
    }

    public function validate(): void
    {
        parent::validate();

        if ($this->sourceFieldName === null) {
            throw new IllegalStateException("Source field name cannot be null.");
        }
        if ($this->embeddingsGenerationTaskIdentifier === null) {
            throw new IllegalStateException("EmbeddingsGenerationTaskIdentifier cannot be null.");
        }
    }
}
