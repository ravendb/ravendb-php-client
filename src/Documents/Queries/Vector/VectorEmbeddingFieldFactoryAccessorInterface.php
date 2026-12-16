<?php

namespace RavenDB\Documents\Queries\Vector;

use RavenDB\Documents\Indexes\Vector\VectorEmbeddingType;

interface VectorEmbeddingFieldFactoryAccessorInterface
{
    public function getFieldName(): ?string;

    public function getSourceQuantizationType(): VectorEmbeddingType;

    public function getDestinationQuantizationType(): VectorEmbeddingType;

    public function isBase64Encoded(): bool;

    public function getEmbeddingsGenerationTaskIdentifier(): ?string;
}
