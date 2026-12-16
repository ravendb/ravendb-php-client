<?php

namespace tests\RavenDB\Test\Client\_IncludesTest;

class Dictionary
{
    private ?string $id = null;
    private ?array $dictionaryByUserId = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getDictionaryByUserId(): ?array
    {
        return $this->dictionaryByUserId;
    }

    public function setDictionaryByUserId(?array $dictionaryByUserId): void
    {
        $this->dictionaryByUserId = $dictionaryByUserId;
    }
}
