<?php

namespace tests\RavenDB\Test\MailingList\_AnyBugTest;

class AnyBug
{
    private ?string $id = null;
    private ?array $bugs = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getBugs(): ?array
    {
        return $this->bugs;
    }

    public function setBugs(?array $bugs): void
    {
        $this->bugs = $bugs;
    }
}
