<?php

namespace tests\RavenDB\Test\Client\Queries\_QueryValueConverterTest;

class Hours
{
    public function __construct(private int $hours)
    {
    }

    public function getHours(): int
    {
        return $this->hours;
    }
}
