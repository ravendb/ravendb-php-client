<?php

namespace RavenDB\Documents\Queries\Vector;

use RavenDB\Documents\Indexes\Vector\VectorEmbeddingType;

interface VectorFieldFactoryInterface
{
    public function withText(string $fieldName): VectorEmbeddingTextFieldInterface;

    public function withEmbedding(string $fieldName, ?VectorEmbeddingType $storedEmbeddingQuantization = null): VectorEmbeddingFieldInterface;

    public function withBase64(string $fieldName, ?VectorEmbeddingType $storedEmbeddingQuantization = null): VectorEmbeddingFieldInterface;

    public function withField(string $fieldName): VectorFieldInterface;
}
