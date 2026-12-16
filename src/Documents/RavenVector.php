<?php

namespace RavenDB\Documents;

use ArrayIterator;
use IteratorAggregate;
use Traversable;

class RavenVector implements IteratorAggregate
{
    public const VECTOR_PROPERTY_NAME = '@vector';

    /** @var int[]|float[] */
    private array $embedding;

    /**
     * @param int[]|float[] $embedding
     */
    public function __construct(array $embedding)
    {
        $this->setEmbedding($embedding);
    }

    public function getEmbedding(): array
    {
        return $this->embedding;
    }

    public function setEmbedding(array $embedding): void
    {
        foreach ($embedding as $value) {
            if (!is_int($value) && !is_float($value)) {
                throw new \InvalidArgumentException("The type of embedding must be numeric. Received: " . get_debug_type($value) . ".");
            }
        }

        $this->embedding = array_values($embedding);
    }

    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->embedding);
    }
}
