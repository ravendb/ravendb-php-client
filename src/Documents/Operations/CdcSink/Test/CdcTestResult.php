<?php

namespace RavenDB\Documents\Operations\CdcSink\Test;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CdcTestResult
{
    #[SerializedName("Success")]
    private bool $success = false;

    #[SerializedName("Error")]
    private ?string $error = null;

    #[SerializedName("CompletedTables")]
    private ?array $completedTables = null;

    #[SerializedName("Warnings")]
    private ?array $warnings = null;

    public function isSuccess(): bool
    {
        return $this->success;
    }

    public function setSuccess(bool $success): void
    {
        $this->success = $success;
    }

    public function getError(): ?string
    {
        return $this->error;
    }

    public function setError(?string $error): void
    {
        $this->error = $error;
    }

    public function getCompletedTables(): ?array
    {
        return $this->completedTables;
    }

    public function setCompletedTables(?array $completedTables): void
    {
        $this->completedTables = $completedTables;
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
