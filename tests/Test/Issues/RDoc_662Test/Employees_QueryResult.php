<?php

namespace tests\RavenDB\Test\Issues\RDoc_662Test;

class Employees_QueryResult
{
    private ?array $query = null;

    public function getQuery(): ?array
    {
        return $this->query;
    }

    public function setQuery(?array $query): void
    {
        $this->query = $query;
    }
}
