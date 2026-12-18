<?php

namespace RavenDB\Documents\Operations\CdcSink\Test;

use Symfony\Component\Serializer\Attribute\SerializedName;

class TestCdcSinkMappingResult
{
    #[SerializedName("Results")]
    private ?TestCdcSinkRowResultList $results = null;

    #[SerializedName("Errors")]
    private ?array $errors = null;

    #[SerializedName("Warnings")]
    private ?array $warnings = null;

    public function getResults(): ?TestCdcSinkRowResultList
    {
        return $this->results;
    }

    public function setResults(null|TestCdcSinkRowResultList|array $results): void
    {
        $this->results = is_array($results) ? TestCdcSinkRowResultList::fromArray($results) : $results;
    }

    public function getErrors(): ?array
    {
        return $this->errors;
    }

    public function setErrors(?array $errors): void
    {
        $this->errors = $errors;
    }

    public function getWarnings(): ?array
    {
        return $this->warnings;
    }

    public function setWarnings(?array $warnings): void
    {
        $this->warnings = $warnings;
    }
}
