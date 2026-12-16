<?php

namespace tests\RavenDB\Test\MailingList\_LuceneSearchSampleTest;

class SampleIndexView
{
    private ?string $id = null;
    private ?int $nullableInt = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getNullableInt(): ?int
    {
        return $this->nullableInt;
    }

    public function setNullableInt(?int $nullableInt): void
    {
        $this->nullableInt = $nullableInt;
    }
}
