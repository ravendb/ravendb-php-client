<?php

namespace tests\RavenDB\Test\Issues\RavenDB_17636Test;

class Employee
{
    private ?string $name = null;
    private ?string $manager = null;
    private bool $active = false;
    private int $age = 0;

    public static function create(string $name, ?string $manager, bool $active, int $age): Employee
    {
        $employee = new Employee();
        $employee->name = $name;
        $employee->manager = $manager;
        $employee->active = $active;
        $employee->age = $age;
        return $employee;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getManager(): ?string
    {
        return $this->manager;
    }

    public function setManager(?string $manager): void
    {
        $this->manager = $manager;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): void
    {
        $this->active = $active;
    }

    public function getAge(): int
    {
        return $this->age;
    }

    public function setAge(int $age): void
    {
        $this->age = $age;
    }
}
