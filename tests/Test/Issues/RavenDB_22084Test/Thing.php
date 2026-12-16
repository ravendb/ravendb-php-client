<?php

namespace tests\RavenDB\Test\Issues\RavenDB_22084Test;

class Thing
{
    private Status $status = Status::None;

    public function getStatus(): Status
    {
        return $this->status;
    }

    public function setStatus(Status $status): void
    {
        $this->status = $status;
    }
}
