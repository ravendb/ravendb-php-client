<?php

namespace RavenDB\Documents\Indexes\Vector;

use RavenDB\Exceptions\IllegalStateException;
use Symfony\Component\Serializer\Attribute\SerializedName;

class VectorOptions
{
    #[SerializedName("Dimensions")]
    private ?int $dimensions = null;

    #[SerializedName("SourceEmbeddingType")]
    private VectorEmbeddingType $sourceEmbeddingType;

    #[SerializedName("DestinationEmbeddingType")]
    private VectorEmbeddingType $destinationEmbeddingType;

    #[SerializedName("NumberOfCandidatesForIndexing")]
    private ?int $numberOfCandidatesForIndexing = null;

    #[SerializedName("NumberOfEdges")]
    private ?int $numberOfEdges = null;

    public function __construct(?VectorOptions $options = null)
    {
        $this->sourceEmbeddingType = VectorEmbeddingType::single();
        $this->destinationEmbeddingType = VectorEmbeddingType::single();

        if ($options !== null) {
            $this->dimensions = $options->dimensions;
            $this->sourceEmbeddingType = $options->sourceEmbeddingType;
            $this->destinationEmbeddingType = $options->destinationEmbeddingType;
            $this->numberOfCandidatesForIndexing = $options->numberOfCandidatesForIndexing;
            $this->numberOfEdges = $options->numberOfEdges;
        }
    }

    public function getDimensions(): ?int
    {
        return $this->dimensions;
    }

    public function setDimensions(?int $dimensions): void
    {
        $this->dimensions = $dimensions;
    }

    public function getSourceEmbeddingType(): VectorEmbeddingType
    {
        return $this->sourceEmbeddingType;
    }

    public function setSourceEmbeddingType(VectorEmbeddingType $sourceEmbeddingType): void
    {
        $this->sourceEmbeddingType = $sourceEmbeddingType;
    }

    public function getDestinationEmbeddingType(): VectorEmbeddingType
    {
        return $this->destinationEmbeddingType;
    }

    public function setDestinationEmbeddingType(VectorEmbeddingType $destinationEmbeddingType): void
    {
        $this->destinationEmbeddingType = $destinationEmbeddingType;
    }

    public function getNumberOfCandidatesForIndexing(): ?int
    {
        return $this->numberOfCandidatesForIndexing;
    }

    public function setNumberOfCandidatesForIndexing(null|int|string $numberOfCandidatesForIndexing): void
    {
        $this->numberOfCandidatesForIndexing = $numberOfCandidatesForIndexing === null ? null : intval($numberOfCandidatesForIndexing);
    }

    public function getNumberOfEdges(): ?int
    {
        return $this->numberOfEdges;
    }

    public function setNumberOfEdges(null|int|string $numberOfEdges): void
    {
        $this->numberOfEdges = $numberOfEdges === null ? null : intval($numberOfEdges);
    }

    public function validate(): void
    {
        if ($this->destinationEmbeddingType->isText()) {
            throw new IllegalStateException("Destination embedding type cannot be Text.");
        }
        if ($this->dimensions !== null && $this->dimensions <= 0) {
            throw new IllegalStateException("Number of vector dimensions has to be positive.");
        }
        if ($this->sourceEmbeddingType->isText() && $this->dimensions !== null) {
            throw new IllegalStateException("Dimensions are set internally by the embedder.");
        }
        if (($this->sourceEmbeddingType->isInt8() || $this->sourceEmbeddingType->isBinary())
            && $this->sourceEmbeddingType != $this->destinationEmbeddingType) {
            throw new IllegalStateException("Quantization cannot be performed on already quantized vector.");
        }
        if ($this->numberOfEdges !== null && $this->numberOfEdges <= 0) {
            throw new IllegalStateException("Number of edges has to be positive.");
        }
        if ($this->numberOfCandidatesForIndexing !== null && $this->numberOfCandidatesForIndexing <= 0) {
            throw new IllegalStateException("Number of candidate nodes has to be positive.");
        }
    }
}
