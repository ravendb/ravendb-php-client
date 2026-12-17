<?php

namespace RavenDB\Documents\Operations\AI;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ChunkingOptions
{
    #[SerializedName("ChunkingMethod")]
    private ?ChunkingMethod $chunkingMethod = null;

    #[SerializedName("MaxTokensPerChunk")]
    private int $maxTokensPerChunk = 512;

    #[SerializedName("OverlapTokens")]
    private int $overlapTokens = 0;

    #[SerializedName("ContextPrefix")]
    private ?string $contextPrefix = null;

    public function __construct(?ChunkingMethod $chunkingMethod = null, int $maxTokensPerChunk = 512, int $overlapTokens = 0, ?string $contextPrefix = null)
    {
        $this->chunkingMethod = $chunkingMethod ?? ChunkingMethod::plainTextSplit();
        $this->maxTokensPerChunk = $maxTokensPerChunk;
        $this->overlapTokens = $overlapTokens;
        $this->contextPrefix = $contextPrefix;
    }

    public function validate(string $source, array &$errors): void
    {
        if ($this->contextPrefix !== null && trim($this->contextPrefix) === '') {
            $errors[] = "'" . $source . "': ContextPrefix cannot be empty or whitespace-only. Either provide a non-empty value or omit it.";
        }

        if ($this->maxTokensPerChunk <= 0) {
            $errors[] = "'" . $source . "': MaxTokensPerChunk value has to be greater than 0.";
        }

        if ($this->overlapTokens < 0) {
            $errors[] = "'" . $source . "': OverlapTokens value cannot be negative.";
        }

        if ($this->overlapTokens > $this->maxTokensPerChunk) {
            $errors[] = "'" . $source . "': OverlapTokens cannot be greater than MaxTokensPerChunk.";
        }

        $methodsSupportingOverlapTokens = [ChunkingMethod::markDownSplitParagraphs(), ChunkingMethod::plainTextSplitParagraphs()];
        if ($this->overlapTokens > 0 && !in_array((string)$this->chunkingMethod, array_map('strval', $methodsSupportingOverlapTokens), true)) {
            $errors[] = "'" . $source . "': OverlapTokens option is only supported for the following chunking methods: " . implode(", ", $methodsSupportingOverlapTokens) . ".";
        }
    }

    public static function areEqual(?ChunkingOptions $left, ?ChunkingOptions $right): bool
    {
        if ($left === null || $right === null) {
            return $left === $right;
        }

        return (string)$left->chunkingMethod === (string)$right->chunkingMethod
            && $left->maxTokensPerChunk === $right->maxTokensPerChunk
            && $left->overlapTokens === $right->overlapTokens
            && $left->contextPrefix === $right->contextPrefix;
    }

    public function getChunkingMethod(): ?ChunkingMethod
    {
        return $this->chunkingMethod;
    }

    public function setChunkingMethod(?ChunkingMethod $chunkingMethod): void
    {
        $this->chunkingMethod = $chunkingMethod;
    }

    public function getMaxTokensPerChunk(): int
    {
        return $this->maxTokensPerChunk;
    }

    public function setMaxTokensPerChunk(int $maxTokensPerChunk): void
    {
        $this->maxTokensPerChunk = $maxTokensPerChunk;
    }

    public function getOverlapTokens(): int
    {
        return $this->overlapTokens;
    }

    public function setOverlapTokens(int $overlapTokens): void
    {
        $this->overlapTokens = $overlapTokens;
    }

    public function getContextPrefix(): ?string
    {
        return $this->contextPrefix;
    }

    public function setContextPrefix(?string $contextPrefix): void
    {
        $this->contextPrefix = $contextPrefix;
    }
}
