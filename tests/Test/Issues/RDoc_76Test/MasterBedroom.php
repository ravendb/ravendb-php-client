<?php

namespace tests\RavenDB\Test\Issues\RDoc_76Test;

class MasterBedroom
{
    private ?string $sth = null;

    public function __construct(?string $sth = null)
    {
        $this->sth = $sth;
    }

    public function getSth(): ?string
    {
        return $this->sth;
    }

    public function setSth(?string $sth): void
    {
        $this->sth = $sth;
    }
}
