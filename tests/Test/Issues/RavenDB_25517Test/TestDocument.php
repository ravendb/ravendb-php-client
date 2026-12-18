<?php

namespace tests\RavenDB\Test\Issues\RavenDB_25517Test;

class TestDocument
{
    private ?string $id = null;
    private ?string $timeStamp = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getTimeStamp(): ?string
    {
        return $this->timeStamp;
    }

    public function setTimeStamp(?string $timeStamp): void
    {
        $this->timeStamp = $timeStamp;
    }
}
