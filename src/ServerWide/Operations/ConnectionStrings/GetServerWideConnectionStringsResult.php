<?php

namespace RavenDB\ServerWide\Operations\ConnectionStrings;

use RavenDB\Http\ResultInterface;

class GetServerWideConnectionStringsResult implements ResultInterface
{
    /** @var array<ServerWideConnectionString> */
    private array $results = [];

    /** @return array<ServerWideConnectionString> */
    public function getResults(): array
    {
        return $this->results;
    }

    /** @param array<ServerWideConnectionString> $results */
    public function setResults(array $results): void
    {
        $this->results = $results;
    }
}
