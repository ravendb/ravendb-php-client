<?php

namespace RavenDB\Documents\Indexes\Vector;

use RavenDB\Exceptions\IllegalStateException;

class VectorOptionsFactory
{
    private VectorOptions $vectorOptions;

    public function __construct()
    {
        $this->vectorOptions = new VectorOptions();
    }

    public function getVectorOptions(): VectorOptions
    {
        return $this->vectorOptions;
    }

    public function sourceEmbedding(VectorEmbeddingType $sourceType): VectorOptionsFactory
    {
        $this->vectorOptions->setSourceEmbeddingType($sourceType);
        $this->vectorOptions->setDestinationEmbeddingType(
            $sourceType->isInt8() || $sourceType->isBinary() ? $sourceType : VectorEmbeddingType::single()
        );
        return $this;
    }

    public function destinationEmbedding(VectorEmbeddingType $destinationType): VectorOptionsFactory
    {
        $sourceType = $this->vectorOptions->getSourceEmbeddingType();
        if (($sourceType->isInt8() || $sourceType->isBinary()) && $sourceType != $destinationType) {
            throw new IllegalStateException("Cannot change the quantization of the already quantized vector.");
        }

        $this->vectorOptions->setDestinationEmbeddingType($destinationType);
        return $this;
    }

    public function dimensions(?int $dimensions): VectorOptionsFactory
    {
        $this->vectorOptions->setDimensions($dimensions);
        return $this;
    }

    public function numberOfCandidates(int $numberOfCandidates): VectorOptionsFactory
    {
        $this->vectorOptions->setNumberOfCandidatesForIndexing($numberOfCandidates);
        return $this;
    }

    public function numberOfEdges(int $numberOfEdges): VectorOptionsFactory
    {
        $this->vectorOptions->setNumberOfEdges($numberOfEdges);
        return $this;
    }
}
