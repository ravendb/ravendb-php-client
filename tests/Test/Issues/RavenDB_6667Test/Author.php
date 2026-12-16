<?php

namespace tests\RavenDB\Test\Issues\RavenDB_6667Test;

class Author
{
    private ?string $id = null;
    private ?string $name = null;
    private array $bookIds = [];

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

    public function getBookIds(): array
    {
        return $this->bookIds;
    }

    public function setBookIds(array $bookIds): void
    {
        $this->bookIds = $bookIds;
    }
}
