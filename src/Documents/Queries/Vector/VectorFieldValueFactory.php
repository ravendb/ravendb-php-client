<?php

namespace RavenDB\Documents\Queries\Vector;

use RavenDB\Documents\RavenVector;

class VectorFieldValueFactory implements VectorFieldValueFactoryInterface, VectorFieldValueFactoryAccessorInterface
{
    private null|array|RavenVector $embeddings = null;
    private ?string $text = null;
    private ?string $byId = null;
    private ?array $texts = null;
    private ?string $embeddingsGenerationTaskIdentifier = null;

    public function byEmbedding(array|RavenVector $embedding): void
    {
        $this->embeddings = $embedding;
    }

    public function byEmbeddings(array $embeddings): void
    {
        $this->embeddings = $embeddings;
    }

    public function byBase64(string|array $base64Embedding): void
    {
        if (is_array($base64Embedding)) {
            $this->texts = $base64Embedding;
            return;
        }

        $this->text = $base64Embedding;
    }

    public function byText(string $text, ?string $embeddingsGenerationTaskIdentifier = null): void
    {
        $this->text = $text;
        $this->embeddingsGenerationTaskIdentifier = $embeddingsGenerationTaskIdentifier;
    }

    public function byTexts(array $texts, ?string $embeddingsGenerationTaskIdentifier = null): void
    {
        $this->texts = $texts;
        $this->embeddingsGenerationTaskIdentifier = $embeddingsGenerationTaskIdentifier;
    }

    public function forDocument(string $documentId): void
    {
        $this->byId = $documentId;
    }

    public function getEmbeddings(): null|array|RavenVector
    {
        return $this->embeddings;
    }

    public function getText(): ?string
    {
        return $this->text;
    }

    public function getById(): ?string
    {
        return $this->byId;
    }

    public function getTexts(): ?array
    {
        return $this->texts;
    }

    public function getEmbeddingsGenerationTaskIdentifier(): ?string
    {
        return $this->embeddingsGenerationTaskIdentifier;
    }
}
