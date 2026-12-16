<?php

namespace RavenDB\Documents\Queries\Vector;

use RavenDB\Documents\Indexes\Vector\VectorEmbeddingType;
use RavenDB\Exceptions\IllegalStateException;

class VectorEmbeddingFieldFactory implements
    VectorFieldFactoryInterface,
    VectorFieldInterface,
    VectorEmbeddingFieldInterface,
    VectorEmbeddingTextFieldInterface,
    VectorEmbeddingFieldFactoryAccessorInterface
{
    private bool $byFieldMethodUsed = false;
    private ?string $fieldName = null;
    private VectorEmbeddingType $sourceQuantizationType;
    private VectorEmbeddingType $destinationQuantizationType;
    private bool $base64Encoded = false;
    private ?string $embeddingsGenerationTaskIdentifier = null;

    public function __construct()
    {
        $this->sourceQuantizationType = VectorEmbeddingType::single();
        $this->destinationQuantizationType = VectorEmbeddingType::single();
    }

    public function withText(string $fieldName): VectorEmbeddingTextFieldInterface
    {
        $this->fieldName = $fieldName;
        $this->sourceQuantizationType = VectorEmbeddingType::text();
        $this->destinationQuantizationType = VectorEmbeddingType::single();

        return $this;
    }

    public function withEmbedding(string $fieldName, ?VectorEmbeddingType $storedEmbeddingQuantization = null): VectorEmbeddingFieldInterface
    {
        $this->fieldName = $fieldName;
        $this->sourceQuantizationType = $storedEmbeddingQuantization ?? VectorEmbeddingType::single();
        $this->destinationQuantizationType = $this->sourceQuantizationType;

        return $this;
    }

    public function withBase64(string $fieldName, ?VectorEmbeddingType $storedEmbeddingQuantization = null): VectorEmbeddingFieldInterface
    {
        $this->withEmbedding($fieldName, $storedEmbeddingQuantization);
        $this->base64Encoded = true;

        return $this;
    }

    public function withField(string $fieldName): VectorFieldInterface
    {
        $this->fieldName = $fieldName;
        $this->byFieldMethodUsed = true;

        return $this;
    }

    public function targetQuantization(VectorEmbeddingType $targetEmbeddingQuantization): static
    {
        if ($this->byFieldMethodUsed) {
            throw new IllegalStateException("Cannot use method targetQuantization with withField since quantization is already done by the index.");
        }

        if ($targetEmbeddingQuantization->isText()) {
            throw new IllegalStateException("Cannot quantize the embedding to Text. This option is only available for sourceQuantizationType.");
        }

        if (($this->sourceQuantizationType->isInt8() || $this->sourceQuantizationType->isBinary())
            && $targetEmbeddingQuantization->getValue() != $this->sourceQuantizationType->getValue()) {
            throw new IllegalStateException("Cannot quantize already quantized embeddings. Source VectorEmbeddingType is "
                . $this->sourceQuantizationType . "; however the destination is " . $targetEmbeddingQuantization . ".");
        }

        $this->destinationQuantizationType = $targetEmbeddingQuantization;

        return $this;
    }

    public function usingTask(string $embeddingsGenerationTaskIdentifier): VectorEmbeddingTextFieldInterface
    {
        $this->embeddingsGenerationTaskIdentifier = $embeddingsGenerationTaskIdentifier;

        return $this;
    }

    public function getFieldName(): ?string
    {
        return $this->fieldName;
    }

    public function getSourceQuantizationType(): VectorEmbeddingType
    {
        return $this->sourceQuantizationType;
    }

    public function getDestinationQuantizationType(): VectorEmbeddingType
    {
        return $this->destinationQuantizationType;
    }

    public function isBase64Encoded(): bool
    {
        return $this->base64Encoded;
    }

    public function getEmbeddingsGenerationTaskIdentifier(): ?string
    {
        return $this->embeddingsGenerationTaskIdentifier;
    }
}
