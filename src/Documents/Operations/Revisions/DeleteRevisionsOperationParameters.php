<?php

namespace RavenDB\Documents\Operations\Revisions;

use DateTimeInterface;
use RavenDB\Exceptions\IllegalArgumentException;

class DeleteRevisionsOperationParameters
{
    private array $documentIds = [];
    private bool $removeForceCreatedRevisions = false;
    private ?array $revisionsChangeVectors = null;
    private ?DateTimeInterface $from = null;
    private ?DateTimeInterface $to = null;

    public function getDocumentIds(): array
    {
        return $this->documentIds;
    }

    public function setDocumentIds(array $documentIds): void
    {
        $this->documentIds = $documentIds;
    }

    public function isRemoveForceCreatedRevisions(): bool
    {
        return $this->removeForceCreatedRevisions;
    }

    public function setRemoveForceCreatedRevisions(bool $removeForceCreatedRevisions): void
    {
        $this->removeForceCreatedRevisions = $removeForceCreatedRevisions;
    }

    public function getRevisionsChangeVectors(): ?array
    {
        return $this->revisionsChangeVectors;
    }

    public function setRevisionsChangeVectors(?array $revisionsChangeVectors): void
    {
        $this->revisionsChangeVectors = $revisionsChangeVectors;
    }

    public function getFrom(): ?DateTimeInterface
    {
        return $this->from;
    }

    public function setFrom(?DateTimeInterface $from): void
    {
        $this->from = $from;
    }

    public function getTo(): ?DateTimeInterface
    {
        return $this->to;
    }

    public function setTo(?DateTimeInterface $to): void
    {
        $this->to = $to;
    }

    public function validate(): void
    {
        if (empty($this->documentIds)) {
            throw new IllegalArgumentException("request 'DocumentIds' cannot be null or empty.");
        }

        foreach ($this->documentIds as $id) {
            if (empty($id)) {
                throw new IllegalArgumentException("request 'DocumentIds' contains null or empty ids.");
            }
        }

        if (empty($this->revisionsChangeVectors)) {
            if ($this->from !== null && $this->to !== null && $this->from >= $this->to) {
                throw new IllegalArgumentException("'To' must be greater than 'From'.");
            }
            return;
        }

        if (count($this->documentIds) > 1) {
            throw new IllegalArgumentException("The request must include exactly one document ID when deleting specific revisions by their change-vectors.");
        }

        if ($this->from !== null) {
            throw new IllegalArgumentException("request 'From' cannot have a value when deleting specific revisions by their change-vectors.");
        }

        if ($this->to !== null) {
            throw new IllegalArgumentException("request 'To' cannot have a value when deleting specific revisions by their change-vectors.");
        }

        foreach ($this->revisionsChangeVectors as $changeVector) {
            if (empty($changeVector)) {
                throw new IllegalArgumentException("request 'RevisionsChangeVectors' contains null or empty change-vectors.");
            }
        }
    }
}
