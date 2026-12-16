<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10637Test;

class Doc
{
    private ?string $id = null;
    private int $intVal = 0;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getIntVal(): int
    {
        return $this->intVal;
    }

    public function setIntVal(int $intVal): void
    {
        $this->intVal = $intVal;
    }
}
