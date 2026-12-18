<?php

namespace RavenDB\Documents\Changes;

class DocumentChange extends DatabaseChange
{
    private ?DocumentChangeTypes $type = null;
    private ?string $id = null;
    private ?string $collectionName = null;
    private ?string $changeVector = null;

    public function getType(): ?DocumentChangeTypes
    {
        return $this->type;
    }

    public function setType(?DocumentChangeTypes $type): void
    {
        $this->type = $type;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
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

    public function __toString(): string
    {
        return $this->type . ' on ' . $this->id;
    }

    public function toJson(): array
    {
        return [
            'Type' => $this->type?->getValue(),
            'Id' => $this->id,
            'CollectionName' => $this->collectionName,
            'ChangeVector' => $this->changeVector,
        ];
    }

    public static function fromJson(array $value): DocumentChange
    {
        $change = new DocumentChange();
        $change->setType(isset($value['Type']) ? new DocumentChangeTypes($value['Type']) : null);
        $change->setId($value['Id'] ?? null);
        $change->setCollectionName($value['CollectionName'] ?? null);
        $change->setChangeVector($value['ChangeVector'] ?? null);
        return $change;
    }
}
