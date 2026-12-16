<?php

namespace tests\RavenDB\Test\Issues\RavenDB_14153Test;

class Team
{
    private ?array $captains = null;

    public function getCaptains(): ?array
    {
        return $this->captains;
    }

    public function setCaptains(?array $captains): void
    {
        $this->captains = $captains;
    }
}
