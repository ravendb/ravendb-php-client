<?php

namespace tests\RavenDB\Test\Issues\RavenDB_22670Test;

class Dto
{
    private ?string $id = null;
    private ?string $name = null;
    private ?string $description = null;

    public static function create(string $name, string $description): Dto
    {
        $dto = new Dto();
        $dto->name = $name;
        $dto->description = $description;
        return $dto;
    }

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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }
}
