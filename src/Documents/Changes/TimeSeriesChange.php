<?php

namespace RavenDB\Documents\Changes;

use DateTimeInterface;
use RavenDB\Primitives\NetISO8601Utils;

class TimeSeriesChange extends DatabaseChange
{
    private ?string $name = null;
    private ?DateTimeInterface $from = null;
    private ?DateTimeInterface $to = null;
    private ?string $documentId = null;
    private ?string $changeVector = null;
    private ?TimeSeriesChangeTypes $type = null;
    private ?string $collectionName = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    /**
     * Null means DateTime.MinValue on the server: the change has no lower bound.
     */
    public function getFrom(): ?DateTimeInterface
    {
        return $this->from;
    }

    public function setFrom(?DateTimeInterface $from): void
    {
        $this->from = $from;
    }

    /**
     * Null means DateTime.MaxValue on the server: the change has no upper bound.
     */
    public function getTo(): ?DateTimeInterface
    {
        return $this->to;
    }

    public function setTo(?DateTimeInterface $to): void
    {
        $this->to = $to;
    }

    public function getDocumentId(): ?string
    {
        return $this->documentId;
    }

    public function setDocumentId(?string $documentId): void
    {
        $this->documentId = $documentId;
    }

    public function getChangeVector(): ?string
    {
        return $this->changeVector;
    }

    public function setChangeVector(?string $changeVector): void
    {
        $this->changeVector = $changeVector;
    }

    public function getType(): ?TimeSeriesChangeTypes
    {
        return $this->type;
    }

    public function setType(?TimeSeriesChangeTypes $type): void
    {
        $this->type = $type;
    }

    public function getCollectionName(): ?string
    {
        return $this->collectionName;
    }

    public function setCollectionName(?string $collectionName): void
    {
        $this->collectionName = $collectionName;
    }

    public function toJson(): array
    {
        return [
            'Name' => $this->name,
            'From' => $this->from !== null ? NetISO8601Utils::format($this->from, true) : null,
            'To' => $this->to !== null ? NetISO8601Utils::format($this->to, true) : null,
            'DocumentId' => $this->documentId,
            'ChangeVector' => $this->changeVector,
            'Type' => $this->type?->getValue(),
            'CollectionName' => $this->collectionName,
        ];
    }

    public static function fromJson(array $value): TimeSeriesChange
    {
        $change = new TimeSeriesChange();
        $change->setName($value['Name'] ?? null);
        $change->setFrom(self::parseBound($value['From'] ?? null, '0001-01-01'));
        $change->setTo(self::parseBound($value['To'] ?? null, '9999-12-31'));
        $change->setDocumentId($value['DocumentId'] ?? null);
        $change->setChangeVector($value['ChangeVector'] ?? null);
        $change->setType(isset($value['Type']) ? new TimeSeriesChangeTypes($value['Type']) : null);
        $change->setCollectionName($value['CollectionName'] ?? null);
        return $change;
    }

    private static function parseBound(?string $value, string $unboundedPrefix): ?DateTimeInterface
    {
        if ($value === null || str_starts_with($value, $unboundedPrefix)) {
            return null;
        }

        return NetISO8601Utils::fromString($value);
    }
}
