<?php

namespace RavenDB\Documents\Operations\SchemaValidation;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ValidateSchemaProgress
{
    #[SerializedName("ErrorCount")]
    private int $errorCount = 0;
    #[SerializedName("ValidatedCount")]
    private int $validatedCount = 0;

    public function getErrorCount(): int
    {
        return $this->errorCount;
    }

    public function setErrorCount(int $errorCount): void
    {
        $this->errorCount = $errorCount;
    }

    public function getValidatedCount(): int
    {
        return $this->validatedCount;
    }

    public function setValidatedCount(int $validatedCount): void
    {
        $this->validatedCount = $validatedCount;
    }
}
