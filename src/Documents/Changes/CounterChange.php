<?php

namespace RavenDB\Documents\Changes;

class CounterChange extends DatabaseChange
{
    private ?string $name = null;
    private int $value = 0;
    private ?string $documentId = null;
    private ?string $collectionName = null;
    private ?string $changeVector = null;
    private ?CounterChangeTypes $type = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getValue(): int
    {
        return $this->value;
    }

    public function setValue(int $value): void
    {
        $this->value = $value;
    }

    public function getDocumentId(): ?string
    {
        return $this->documentId;
    }

    public function setDocumentId(?string $documentId): void
    {
        $this->documentId = $documentId;
    }

    public function getCollectionName(): ?string
    {
        return $this->collectionName;
    }

    public function setCollectionName(?string $collectionName): void
    {
        $this->collectionName = $collectionName;
    }

    public function getChangeVector(): ?string
    {
        return $this->changeVector;
    }

    public function setChangeVector(?string $changeVector): void
    {
        $this->changeVector = $changeVector;
    }

    public function getType(): ?CounterChangeTypes
    {
        return $this->type;
    }

    public function setType(?CounterChangeTypes $type): void
    {
        $this->type = $type;
    }

    public function toJson(): array
    {
        return [
            'Name' => $this->name,
            'Value' => $this->value,
            'DocumentId' => $this->documentId,
            'CollectionName' => $this->collectionName,
            'ChangeVector' => $this->changeVector,
            'Type' => $this->type?->getValue(),
        ];
    }

    public static function fromJson(array $value): CounterChange
    {
        $change = new CounterChange();
        $change->setName($value['Name'] ?? null);
        $change->setValue((int)($value['Value'] ?? 0));
        $change->setDocumentId($value['DocumentId'] ?? null);
        $change->setCollectionName($value['CollectionName'] ?? null);
        $change->setChangeVector($value['ChangeVector'] ?? null);
        $change->setType(isset($value['Type']) ? new CounterChangeTypes($value['Type']) : null);
        return $change;
    }
}
