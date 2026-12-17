<?php

namespace RavenDB\Documents\Operations\AI;

use RavenDB\Type\ValueObjectInterface;
use Symfony\Component\Serializer\Attribute\SerializedName;

abstract class AbstractAiSettings
{
    #[SerializedName("EmbeddingsMaxConcurrentBatches")]
    private ?int $embeddingsMaxConcurrentBatches = null;

    public function validateFields(array &$errors): void
    {
        if ($this->embeddingsMaxConcurrentBatches !== null && $this->embeddingsMaxConcurrentBatches <= 0) {
            $errors[] = "Value of `EmbeddingsMaxConcurrentBatches` field must be a positive number.";
        }
    }

    abstract public function compare(?AbstractAiSettings $other): int;

    public function getEmbeddingsMaxConcurrentBatches(): ?int
    {
        return $this->embeddingsMaxConcurrentBatches;
    }

    public function setEmbeddingsMaxConcurrentBatches(?int $embeddingsMaxConcurrentBatches): void
    {
        $this->embeddingsMaxConcurrentBatches = $embeddingsMaxConcurrentBatches;
    }

    protected static function isNullOrWhiteSpace(?string $value): bool
    {
        return $value === null || trim($value) === '';
    }

    protected static function differs(null|string|int|float|bool|ValueObjectInterface $left, null|string|int|float|bool|ValueObjectInterface $right): bool
    {
        if ($left === null || $right === null) {
            return $left !== $right;
        }

        if (is_float($left) || is_float($right)) {
            return abs($left - $right) > PHP_FLOAT_EPSILON;
        }

        if ($left instanceof ValueObjectInterface || $right instanceof ValueObjectInterface) {
            return (string)$left !== (string)$right;
        }

        return $left !== $right;
    }
}
