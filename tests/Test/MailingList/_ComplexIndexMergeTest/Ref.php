<?php

namespace tests\RavenDB\Test\MailingList\_ComplexIndexMergeTest;

class Ref
{
    private ?string $id = "00000000-0000-0000-0000-000000000000";

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }
}
