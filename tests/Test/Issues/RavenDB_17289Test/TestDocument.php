<?php

namespace tests\RavenDB\Test\Issues\RavenDB_17289Test;

use DateTime;

class TestDocument
{
    private ?string $value = null;
    private ?DateTime $date = null;
    private array $dateDictionary = [];
    private array $list = [];
    private array $dictionary = [];
    private array $dictionary2 = [];

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(?string $value): void
    {
        $this->value = $value;
    }

    public function getDate(): ?DateTime
    {
        return $this->date;
    }

    public function setDate(?DateTime $date): void
    {
        $this->date = $date;
    }

    public function getDateDictionary(): array
    {
        return $this->dateDictionary;
    }

    public function setDateDictionary(array $dateDictionary): void
    {
        $this->dateDictionary = $dateDictionary;
    }

    public function getList(): array
    {
        return $this->list;
    }

    public function setList(array $list): void
    {
        $this->list = $list;
    }

    public function getDictionary(): array
    {
        return $this->dictionary;
    }

    public function setDictionary(array $dictionary): void
    {
        $this->dictionary = $dictionary;
    }

    public function getDictionary2(): array
    {
        return $this->dictionary2;
    }

    public function setDictionary2(array $dictionary2): void
    {
        $this->dictionary2 = $dictionary2;
    }
}
