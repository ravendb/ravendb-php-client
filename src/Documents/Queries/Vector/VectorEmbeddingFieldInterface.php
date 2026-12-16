<?php

namespace RavenDB\Documents\Queries\Vector;

use RavenDB\Documents\Indexes\Vector\VectorEmbeddingType;

interface VectorEmbeddingFieldInterface
{
    public function targetQuantization(VectorEmbeddingType $targetEmbeddingQuantization): VectorEmbeddingFieldInterface;
}
