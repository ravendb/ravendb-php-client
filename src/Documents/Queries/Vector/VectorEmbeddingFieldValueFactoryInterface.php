<?php

namespace RavenDB\Documents\Queries\Vector;

use RavenDB\Documents\RavenVector;

interface VectorEmbeddingFieldValueFactoryInterface
{
    /**
     * @param int[]|float[]|RavenVector $embedding
     */
    public function byEmbedding(array|RavenVector $embedding): void;

    /**
     * @param int[][]|float[][] $embeddings
     */
    public function byEmbeddings(array $embeddings): void;

    /**
     * @param string|string[] $base64Embedding
     */
    public function byBase64(string|array $base64Embedding): void;
}
