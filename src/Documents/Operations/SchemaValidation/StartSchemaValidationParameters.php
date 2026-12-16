<?php

namespace RavenDB\Documents\Operations\SchemaValidation;

use Symfony\Component\Serializer\Attribute\SerializedName;

class StartSchemaValidationParameters
{
    #[SerializedName("SchemaDefinition")]
    private ?string $schemaDefinition = null;
    #[SerializedName("Collection")]
    private ?string $collection = null;
    #[SerializedName("MaxErrorMessages")]
    private ?int $maxErrorMessages = null;
    #[SerializedName("MaxDocumentsToValidate")]
    private ?int $maxDocumentsToValidate = null;
    #[SerializedName("StartEtag")]
    private ?int $startEtag = null;

    public function getSchemaDefinition(): ?string
    {
        return $this->schemaDefinition;
    }

    public function setSchemaDefinition(?string $schemaDefinition): void
    {
        $this->schemaDefinition = $schemaDefinition;
    }

    public function getCollection(): ?string
    {
        return $this->collection;
    }

    public function setCollection(?string $collection): void
    {
        $this->collection = $collection;
    }

    public function getMaxErrorMessages(): ?int
    {
        return $this->maxErrorMessages;
    }

    public function setMaxErrorMessages(?int $maxErrorMessages): void
    {
        $this->maxErrorMessages = $maxErrorMessages;
    }

    public function getMaxDocumentsToValidate(): ?int
    {
        return $this->maxDocumentsToValidate;
    }

    public function setMaxDocumentsToValidate(?int $maxDocumentsToValidate): void
    {
        $this->maxDocumentsToValidate = $maxDocumentsToValidate;
    }

    public function getStartEtag(): ?int
    {
        return $this->startEtag;
    }

    public function setStartEtag(?int $startEtag): void
    {
        $this->startEtag = $startEtag;
    }
}
