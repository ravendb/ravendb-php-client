<?php

namespace RavenDB\Documents\Operations\Revisions;

use Symfony\Component\Serializer\Attribute\SerializedName;

abstract class OperationResult
{
    #[SerializedName('ScannedRevisions')]
    private int $scannedRevisions = 0;

    #[SerializedName('ScannedDocuments')]
    private int $scannedDocuments = 0;

    #[SerializedName('Warnings')]
    private array $warnings = [];

    #[SerializedName('Message')]
    private ?string $message = null;

    #[SerializedName('LastProcessedEtags')]
    private array $lastProcessedEtags = [];

    #[SerializedName('EtagBarriersUsed')]
    private array $etagBarriersUsed = [];

    #[SerializedName('NodeTags')]
    private array $nodeTags = [];

    public function getScannedRevisions(): int
    {
        return $this->scannedRevisions;
    }

    public function setScannedRevisions(int $scannedRevisions): void
    {
        $this->scannedRevisions = $scannedRevisions;
    }

    public function getScannedDocuments(): int
    {
        return $this->scannedDocuments;
    }

    public function setScannedDocuments(int $scannedDocuments): void
    {
        $this->scannedDocuments = $scannedDocuments;
    }

    public function getWarnings(): array
    {
        return $this->warnings;
    }

    public function setWarnings(?array $warnings): void
    {
        $this->warnings = $warnings ?? [];
    }

    public function warn(string $id, string $message): void
    {
        $this->warnings[$id] = $message;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(?string $message): void
    {
        $this->message = $message;
    }

    public function getLastProcessedEtags(): array
    {
        return $this->lastProcessedEtags;
    }

    public function setLastProcessedEtags(?array $lastProcessedEtags): void
    {
        $this->lastProcessedEtags = $lastProcessedEtags ?? [];
    }

    public function getEtagBarriersUsed(): array
    {
        return $this->etagBarriersUsed;
    }

    public function setEtagBarriersUsed(?array $etagBarriersUsed): void
    {
        $this->etagBarriersUsed = $etagBarriersUsed ?? [];
    }

    public function getNodeTags(): array
    {
        return $this->nodeTags;
    }

    public function setNodeTags(?array $nodeTags): void
    {
        $this->nodeTags = $nodeTags ?? [];
    }
}
