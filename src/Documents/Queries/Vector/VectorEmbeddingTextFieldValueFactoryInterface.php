<?php

namespace RavenDB\Documents\Queries\Vector;

interface VectorEmbeddingTextFieldValueFactoryInterface
{
    public function byText(string $text, ?string $embeddingsGenerationTaskIdentifier = null): void;

    public function forDocument(string $documentId): void;

    /**
     * @param string[] $texts
     */
    public function byTexts(array $texts, ?string $embeddingsGenerationTaskIdentifier = null): void;
}
