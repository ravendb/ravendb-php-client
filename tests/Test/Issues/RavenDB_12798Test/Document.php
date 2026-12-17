<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12798Test;

class Document
{
    private ?array $idCollection = ["items/1", "items/2"];

    public function getIdCollection(): ?array
    {
        return $this->idCollection;
    }

    public function setIdCollection(?array $idCollection): void
    {
        $this->idCollection = $idCollection;
    }
}
