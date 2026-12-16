<?php

namespace RavenDB\Documents\Queries\Vector;

use RavenDB\Documents\Indexes\Vector\VectorEmbeddingType;

interface VectorEmbeddingTextFieldInterface
{
    public function targetQuantization(VectorEmbeddingType $targetEmbeddingQuantization): VectorEmbeddingTextFieldInterface;

    public function usingTask(string $embeddingsGenerationTaskIdentifier): VectorEmbeddingTextFieldInterface;
}
