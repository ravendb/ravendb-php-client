<?php

namespace tests\RavenDB\Test\Issues\RavenDB_27517Test;

class Employee
{
    private ?string $id = null;
    private ?string $name = null;
    private ?string $category = null;

    public static function create(string $name, string $category): Employee
    {
        $employee = new Employee();
        $employee->name = $name;
        $employee->category = $category;
        return $employee;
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

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(?string $category): void
    {
        $this->category = $category;
    }
}
