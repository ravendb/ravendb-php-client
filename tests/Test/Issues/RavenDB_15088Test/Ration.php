<?php

namespace tests\RavenDB\Test\Issues\RavenDB_15088Test;

class Ration
{
    private array $composition = [];
    private ?string $name = null;

    public function getComposition(): array
    {
        return $this->composition;
    }

    public function setComposition(array $composition): void
    {
        $this->composition = $composition;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }
}
