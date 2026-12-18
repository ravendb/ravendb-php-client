<?php

namespace RavenDB\Documents\Operations\CdcSink\Test;

use Symfony\Component\Serializer\Attribute\SerializedName;

class TestCdcSinkRowResult
{
    #[SerializedName("DocumentId")]
    private ?string $documentId = null;

    #[SerializedName("Document")]
    private ?string $document = null;

    #[SerializedName("SourceRow")]
    private ?string $sourceRow = null;

    #[SerializedName("WouldDelete")]
    private bool $wouldDelete = false;

    #[SerializedName("IgnoreDeletes")]
    private bool $ignoreDeletes = false;

    #[SerializedName("DebugOutput")]
    private ?array $debugOutput = null;

    #[SerializedName("Error")]
    private ?string $error = null;

    public function getDocumentId(): ?string
    {
        return $this->documentId;
    }

    public function setDocumentId(?string $documentId): void
    {
        $this->documentId = $documentId;
    }

    public function getDocument(): ?string
    {
        return $this->document;
    }

    public function setDocument(?string $document): void
    {
        $this->document = $document;
    }

    public function getSourceRow(): ?string
    {
        return $this->sourceRow;
    }

    public function setSourceRow(?string $sourceRow): void
    {
        $this->sourceRow = $sourceRow;
    }

    public function isWouldDelete(): bool
    {
        return $this->wouldDelete;
    }

    public function setWouldDelete(bool $wouldDelete): void
    {
        $this->wouldDelete = $wouldDelete;
    }

    public function isIgnoreDeletes(): bool
    {
        return $this->ignoreDeletes;
    }

    public function setIgnoreDeletes(bool $ignoreDeletes): void
    {
        $this->ignoreDeletes = $ignoreDeletes;
    }

    public function getDebugOutput(): ?array
    {
        return $this->debugOutput;
    }

    public function setDebugOutput(?array $debugOutput): void
    {
        $this->debugOutput = $debugOutput;
    }

    public function getError(): ?string
    {
        return $this->error;
    }

    public function setError(?string $error): void
    {
        $this->error = $error;
    }
}
