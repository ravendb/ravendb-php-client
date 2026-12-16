<?php

namespace tests\RavenDB\Test\Issues\_RavenDB_17636Test;

class Projection
{
    private ?string $name = null;
    private ?string $managerName = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getManagerName(): ?string
    {
        return $this->managerName;
    }

    public function setManagerName(?string $managerName): void
    {
        $this->managerName = $managerName;
    }
}
