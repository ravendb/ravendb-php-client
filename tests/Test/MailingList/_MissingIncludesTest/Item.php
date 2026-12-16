<?php

namespace tests\RavenDB\Test\MailingList\_MissingIncludesTest;

class Item
{
    private ?string $parent = null;

    public function getParent(): ?string
    {
        return $this->parent;
    }

    public function setParent(?string $parent): void
    {
        $this->parent = $parent;
    }
}
