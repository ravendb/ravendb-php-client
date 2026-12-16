<?php

namespace tests\RavenDB\Test\MailingList\_ProjectionTest;

class FooWithFooId
{
    private ?string $fooId = null;
    private ?int $data = null;

    public function getFooId(): ?string
    {
        return $this->fooId;
    }

    public function setFooId(?string $fooId): void
    {
        $this->fooId = $fooId;
    }

    public function getData(): ?int
    {
        return $this->data;
    }

    public function setData(?int $data): void
    {
        $this->data = $data;
    }
}
