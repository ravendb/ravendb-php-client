<?php

namespace tests\RavenDB\Test\Issues\RavenDB_11604Test;

class UserGroup
{
    private int $group = 0;

    public function getGroup(): int
    {
        return $this->group;
    }

    public function setGroup(int $group): void
    {
        $this->group = $group;
    }
}
