<?php

namespace RavenDB\Documents\Indexes\Vector;

use RavenDB\Type\ValueObjectInterface;

class VectorEmbeddingType implements ValueObjectInterface
{
    private const SINGLE = 'Single';
    private const INT8 = 'Int8';
    private const BINARY = 'Binary';
    private const TEXT = 'Text';

    private string $value;

    public function __construct(string $value)
    {
        $this->setValue($value);
    }

    public function __toString(): string
    {
        return $this->getValue();
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function setValue(string $value): void
    {
        $this->value = $value;
    }

    public function isSingle(): bool
    {
        return $this->value == self::SINGLE;
    }

    public static function single(): VectorEmbeddingType
    {
        return new VectorEmbeddingType(self::SINGLE);
    }

    public function isInt8(): bool
    {
        return $this->value == self::INT8;
    }

    public static function int8(): VectorEmbeddingType
    {
        return new VectorEmbeddingType(self::INT8);
    }

    public function isBinary(): bool
    {
        return $this->value == self::BINARY;
    }

    public static function binary(): VectorEmbeddingType
    {
        return new VectorEmbeddingType(self::BINARY);
    }

    public function isText(): bool
    {
        return $this->value == self::TEXT;
    }

    public static function text(): VectorEmbeddingType
    {
        return new VectorEmbeddingType(self::TEXT);
    }
}
