<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3543Test;

class Lead
{
    private ?Status $status = null;

    public function __construct(?Status $status = null)
    {
        $this->status = $status;
    }

    public function getStatus(): ?Status
    {
        return $this->status;
    }

    public function setStatus(?Status $status): void
    {
        $this->status = $status;
    }
}
