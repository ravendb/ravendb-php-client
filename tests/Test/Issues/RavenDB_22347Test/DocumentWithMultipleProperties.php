<?php

namespace tests\RavenDB\Test\Issues\RavenDB_22347Test;

class DocumentWithMultipleProperties
{
    private ?string $name = null;
    private ?int $count = null;
    private ?array $values = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getCount(): ?int
    {
        return $this->count;
    }

    public function setCount(?int $count): void
    {
        $this->count = $count;
    }

    public function getValues(): ?array
    {
        return $this->values;
    }

    public function setValues(?array $values): void
    {
        $this->values = $values;
    }
}
