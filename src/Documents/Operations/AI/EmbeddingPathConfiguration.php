<?php

namespace RavenDB\Documents\Operations\AI;

use Symfony\Component\Serializer\Attribute\SerializedName;

class EmbeddingPathConfiguration
{
    #[SerializedName("Path")]
    private ?string $path = null;

    #[SerializedName("ChunkingOptions")]
    private ?ChunkingOptions $chunkingOptions = null;

    public function __construct(?string $path = null, ?ChunkingOptions $chunkingOptions = null)
    {
        $this->path = $path;
        $this->chunkingOptions = $chunkingOptions;
    }

    public static function areEqual(?EmbeddingPathConfiguration $left, ?EmbeddingPathConfiguration $right): bool
    {
        if ($left === null || $right === null) {
            return $left === $right;
        }

        return $left->path === $right->path && ChunkingOptions::areEqual($left->chunkingOptions, $right->chunkingOptions);
    }

    public function getPath(): ?string
    {
        return $this->path;
    }

    public function setPath(?string $path): void
    {
        $this->path = $path;
    }

    public function getChunkingOptions(): ?ChunkingOptions
    {
        return $this->chunkingOptions;
    }

    public function setChunkingOptions(?ChunkingOptions $chunkingOptions): void
    {
        $this->chunkingOptions = $chunkingOptions;
    }
}
