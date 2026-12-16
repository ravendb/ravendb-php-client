<?php

namespace tests\RavenDB\Test\MailingList\_ProjectionTest;

class FooWithId
{
    private ?string $id = null;
    private ?int $data = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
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
