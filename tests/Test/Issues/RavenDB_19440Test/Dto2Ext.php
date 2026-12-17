<?php

namespace tests\RavenDB\Test\Issues\RavenDB_19440Test;

class Dto2Ext
{
    private ?string $id = null;
    private ?string $name = null;
    private ?string $secondName = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getSecondName(): ?string
    {
        return $this->secondName;
    }

    public function setSecondName(?string $secondName): void
    {
        $this->secondName = $secondName;
    }
}
