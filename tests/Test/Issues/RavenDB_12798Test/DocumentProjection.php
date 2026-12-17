<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12798Test;

class DocumentProjection
{
    private int $idCount = 0;

    public function getIdCount(): int
    {
        return $this->idCount;
    }

    public function setIdCount(int $idCount): void
    {
        $this->idCount = $idCount;
    }
}
