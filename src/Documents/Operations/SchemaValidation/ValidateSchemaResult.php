<?php

namespace RavenDB\Documents\Operations\SchemaValidation;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ValidateSchemaResult extends ValidateSchemaProgress
{
    #[SerializedName("Errors")]
    private ?array $errors = null;
    #[SerializedName("LastEtag")]
    private int $lastEtag = 0;

    public function getErrors(): ?array
    {
        return $this->errors;
    }

    public function setErrors(?array $errors): void
    {
        $this->errors = $errors;
    }

    public function getLastEtag(): int
    {
        return $this->lastEtag;
    }

    public function setLastEtag(int $lastEtag): void
    {
        $this->lastEtag = $lastEtag;
    }
}
