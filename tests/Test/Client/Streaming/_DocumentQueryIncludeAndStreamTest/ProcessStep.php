<?php

namespace tests\RavenDB\Test\Client\Streaming\_DocumentQueryIncludeAndStreamTest;

use DateTimeInterface;

class ProcessStep
{
    public ?string $id = null;
    public ?string $stepExecutionsId = null;
    public ?string $deviceSerial = null;
    public ?string $stepName = null;
    public int $group = 0;
    public ?DateTimeInterface $start = null;
    public ?DateTimeInterface $stop = null;
}
