<?php

namespace tests\RavenDB\Test\Issues\_RavenDB_17636Test;

class Summary
{
    private ?int $count = null;
    private ?string $manager = null;

    public function getCount(): ?int
    {
        return $this->count;
    }

    public function setCount(?int $count): void
    {
        $this->count = $count;
    }

    public function getManager(): ?string
    {
        return $this->manager;
    }

    public function setManager(?string $manager): void
    {
        $this->manager = $manager;
    }
}
