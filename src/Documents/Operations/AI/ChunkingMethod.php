<?php

namespace RavenDB\Documents\Operations\AI;

use RavenDB\Type\ValueObjectInterface;

class ChunkingMethod implements ValueObjectInterface
{
    private const PLAIN_TEXT_SPLIT = 'PlainTextSplit';
    private const PLAIN_TEXT_SPLIT_LINES = 'PlainTextSplitLines';
    private const PLAIN_TEXT_SPLIT_PARAGRAPHS = 'PlainTextSplitParagraphs';
    private const MARK_DOWN_SPLIT_LINES = 'MarkDownSplitLines';
    private const MARK_DOWN_SPLIT_PARAGRAPHS = 'MarkDownSplitParagraphs';
    private const HTML_STRIP = 'HtmlStrip';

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

    public function isPlainTextSplit(): bool
    {
        return $this->value == self::PLAIN_TEXT_SPLIT;
    }

    public static function plainTextSplit(): ChunkingMethod
    {
        return new ChunkingMethod(self::PLAIN_TEXT_SPLIT);
    }

    public function isPlainTextSplitLines(): bool
    {
        return $this->value == self::PLAIN_TEXT_SPLIT_LINES;
    }

    public static function plainTextSplitLines(): ChunkingMethod
    {
        return new ChunkingMethod(self::PLAIN_TEXT_SPLIT_LINES);
    }

    public function isPlainTextSplitParagraphs(): bool
    {
        return $this->value == self::PLAIN_TEXT_SPLIT_PARAGRAPHS;
    }

    public static function plainTextSplitParagraphs(): ChunkingMethod
    {
        return new ChunkingMethod(self::PLAIN_TEXT_SPLIT_PARAGRAPHS);
    }

    public function isMarkDownSplitLines(): bool
    {
        return $this->value == self::MARK_DOWN_SPLIT_LINES;
    }

    public static function markDownSplitLines(): ChunkingMethod
    {
        return new ChunkingMethod(self::MARK_DOWN_SPLIT_LINES);
    }

    public function isMarkDownSplitParagraphs(): bool
    {
        return $this->value == self::MARK_DOWN_SPLIT_PARAGRAPHS;
    }

    public static function markDownSplitParagraphs(): ChunkingMethod
    {
        return new ChunkingMethod(self::MARK_DOWN_SPLIT_PARAGRAPHS);
    }

    public function isHtmlStrip(): bool
    {
        return $this->value == self::HTML_STRIP;
    }

    public static function htmlStrip(): ChunkingMethod
    {
        return new ChunkingMethod(self::HTML_STRIP);
    }
}
