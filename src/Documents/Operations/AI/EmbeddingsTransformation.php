<?php

namespace RavenDB\Documents\Operations\AI;

use Symfony\Component\Serializer\Attribute\SerializedName;

class EmbeddingsTransformation
{
    public const GENERATE_EMBEDDINGS_FUNCTION_NAME = "embeddings.generate";

    #[SerializedName("Script")]
    private ?string $script = null;

    #[SerializedName("ChunkingOptions")]
    private ?ChunkingOptions $chunkingOptions = null;

    public function __construct(?string $script = null)
    {
        $this->script = $script;
        $this->chunkingOptions = new ChunkingOptions(ChunkingMethod::plainTextSplit(), 256);
    }

    public function validate(array &$errors): void
    {
        if (!str_contains($this->script ?? '', self::GENERATE_EMBEDDINGS_FUNCTION_NAME)) {
            $errors[] = "Transformation script must use " . self::GENERATE_EMBEDDINGS_FUNCTION_NAME . " method.";
        }

        $this->chunkingOptions?->validate(self::GENERATE_EMBEDDINGS_FUNCTION_NAME, $errors);
    }

    public static function areEqual(?EmbeddingsTransformation $left, ?EmbeddingsTransformation $right): bool
    {
        if ($left === null || $right === null) {
            return $left === $right;
        }

        return $left->script === $right->script && ChunkingOptions::areEqual($left->chunkingOptions, $right->chunkingOptions);
    }

    public function getScript(): ?string
    {
        return $this->script;
    }

    public function setScript(?string $script): void
    {
        $this->script = $script;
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
