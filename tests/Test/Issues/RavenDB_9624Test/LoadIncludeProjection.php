<?php

namespace tests\RavenDB\Test\Issues\RavenDB_9624Test;

class LoadIncludeProjection
{
    private ?string $load = null;
    private ?string $include = null;

    public function getLoad(): ?string
    {
        return $this->load;
    }

    public function setLoad(?string $load): void
    {
        $this->load = $load;
    }

    public function getInclude(): ?string
    {
        return $this->include;
    }

    public function setInclude(?string $include): void
    {
        $this->include = $include;
    }
}
