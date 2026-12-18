<?php

namespace RavenDB\Documents\Operations\CdcSink;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CdcColumnMapping
{
    #[SerializedName("Column")]
    private ?string $column = null;

    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("Type")]
    private ?CdcColumnType $type = null;

    public function getColumn(): ?string
    {
        return $this->column;
    }

    public function setColumn(?string $column): void
    {
        $this->column = $column;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getType(): ?CdcColumnType
    {
        return $this->type;
    }

    public function setType(?CdcColumnType $type): void
    {
        $this->type = $type;
    }
}
