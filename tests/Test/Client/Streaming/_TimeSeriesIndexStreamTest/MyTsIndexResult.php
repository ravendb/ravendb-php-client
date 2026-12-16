<?php

namespace tests\RavenDB\Test\Client\Streaming\_TimeSeriesIndexStreamTest;

use DateTimeInterface;

class MyTsIndexResult
{
    public ?float $heartBeat = null;
    public ?DateTimeInterface $timestamp = null;
    public ?string $user = null;
}
