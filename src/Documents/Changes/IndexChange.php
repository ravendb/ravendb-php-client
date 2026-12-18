<?php

namespace RavenDB\Documents\Changes;

class IndexChange extends DatabaseChange
{
    private ?IndexChangeTypes $type = null;
    private ?string $name = null;

    public function getType(): ?IndexChangeTypes
    {
        return $this->type;
    }

    public function setType(?IndexChangeTypes $type): void
    {
        $this->type = $type;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function __toString(): string
    {
        return $this->type . ' on ' . $this->name;
    }

    public function toJson(): array
    {
        return [
            'Name' => $this->name,
            'Type' => $this->type?->getValue(),
        ];
    }

    public static function fromJson(array $value): IndexChange
    {
        $change = new IndexChange();
        $change->setType(isset($value['Type']) ? new IndexChangeTypes($value['Type']) : null);
        $change->setName($value['Name'] ?? null);
        return $change;
    }
}
