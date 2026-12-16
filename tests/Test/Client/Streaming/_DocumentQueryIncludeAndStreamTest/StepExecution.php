<?php

namespace tests\RavenDB\Test\Client\Streaming\_DocumentQueryIncludeAndStreamTest;

use DateTimeInterface;

class StepExecution
{
    public int $group = 0;
    public ?DateTimeInterface $executionStopTime = null;
}
