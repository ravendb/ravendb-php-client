<?php

namespace tests\RavenDB\Test\Issues\RavenDB_14361Test;

class TestDocument
{
    private ?string $name = null;
    private ?array $headers = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getHeaders(): ?array
    {
        return $this->headers;
    }

    public function setHeaders(?array $headers): void
    {
        $this->headers = $headers;
    }
}
