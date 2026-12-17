<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3401Test;

class CustomerProjection
{
    private ?string $name = null;
    private ?string $otherThanName = null;
    private ?string $otherThanName2 = null;
    private ?string $anotherOtherThanName = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getOtherThanName(): ?string
    {
        return $this->otherThanName;
    }

    public function setOtherThanName(?string $otherThanName): void
    {
        $this->otherThanName = $otherThanName;
    }

    public function getOtherThanName2(): ?string
    {
        return $this->otherThanName2;
    }

    public function setOtherThanName2(?string $otherThanName2): void
    {
        $this->otherThanName2 = $otherThanName2;
    }

    public function getAnotherOtherThanName(): ?string
    {
        return $this->anotherOtherThanName;
    }

    public function setAnotherOtherThanName(?string $anotherOtherThanName): void
    {
        $this->anotherOtherThanName = $anotherOtherThanName;
    }
}
