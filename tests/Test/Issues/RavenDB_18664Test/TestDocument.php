<?php

namespace tests\RavenDB\Test\Issues\RavenDB_18664Test;

class TestDocument
{
    private ?string $id = null;
    private ?string $comment = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getComment(): ?string
    {
        return $this->comment;
    }

    public function setComment(?string $comment): void
    {
        $this->comment = $comment;
    }
}
