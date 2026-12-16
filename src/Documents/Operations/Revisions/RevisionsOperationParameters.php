<?php

namespace RavenDB\Documents\Operations\Revisions;

use Symfony\Component\Serializer\Attribute\SerializedName;

class RevisionsOperationParameters
{
    #[SerializedName('Collections')]
    private ?array $collections = null;

    #[SerializedName('ContinuationParameters')]
    private ?RevisionsOperationContinuationParameters $continuationParameters = null;

    public function getCollections(): ?array
    {
        return $this->collections;
    }

    public function setCollections(?array $collections): void
    {
        $this->collections = $collections;
    }

    public function getContinuationParameters(): ?RevisionsOperationContinuationParameters
    {
        return $this->continuationParameters;
    }

    public function setContinuationParameters(?RevisionsOperationContinuationParameters $continuationParameters): void
    {
        $this->continuationParameters = $continuationParameters;
    }

    public function nodeTagFor(?string $databaseName): ?string
    {
        return $this->continuationParameters?->getNodeTags()[$databaseName] ?? null;
    }
}
