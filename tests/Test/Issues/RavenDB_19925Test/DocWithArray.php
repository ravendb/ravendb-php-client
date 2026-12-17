<?php

namespace tests\RavenDB\Test\Issues\RavenDB_19925Test;

class DocWithArray
{
    private ?string $id = null;
    private ?array $arrayStr = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getArrayStr(): ?array
    {
        return $this->arrayStr;
    }

    public function setArrayStr(?array $arrayStr): void
    {
        $this->arrayStr = $arrayStr;
    }
}
