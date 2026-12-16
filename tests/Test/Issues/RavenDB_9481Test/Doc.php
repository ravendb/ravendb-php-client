<?php

namespace tests\RavenDB\Test\Issues\RavenDB_9481Test;

use DateTime;

class Doc
{
    private ?string $id = null;
    private ?int $intVal = null;
    private ?DateTime $dateVal = null;
    private ?DateTime $dateValNullable = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getIntVal(): ?int
    {
        return $this->intVal;
    }

    public function setIntVal(?int $intVal): void
    {
        $this->intVal = $intVal;
    }

    public function getDateVal(): ?DateTime
    {
        return $this->dateVal;
    }

    public function setDateVal(?DateTime $dateVal): void
    {
        $this->dateVal = $dateVal;
    }

    public function getDateValNullable(): ?DateTime
    {
        return $this->dateValNullable;
    }

    public function setDateValNullable(?DateTime $dateValNullable): void
    {
        $this->dateValNullable = $dateValNullable;
    }
}
