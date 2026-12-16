<?php

namespace tests\RavenDB\Test\MailingList\_ProjectionTest;

class FooWithFooIdAndId
{
    private ?string $fooId = null;
    private ?string $id = null;
    private ?int $data2 = null;

    public function getFooId(): ?string
    {
        return $this->fooId;
    }

    public function setFooId(?string $fooId): void
    {
        $this->fooId = $fooId;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getData2(): ?int
    {
        return $this->data2;
    }

    public function setData2(?int $data2): void
    {
        $this->data2 = $data2;
    }
}
