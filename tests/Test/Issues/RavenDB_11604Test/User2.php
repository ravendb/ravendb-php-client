<?php

namespace tests\RavenDB\Test\Issues\RavenDB_11604Test;

class User2
{
    private ?Group $group = null;

    public function getGroup(): ?Group
    {
        return $this->group;
    }

    public function setGroup(?Group $group): void
    {
        $this->group = $group;
    }
}
