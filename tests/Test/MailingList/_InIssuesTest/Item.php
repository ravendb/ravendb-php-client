<?php

namespace tests\RavenDB\Test\MailingList\_InIssuesTest;

class Item
{
    private ?string $key = null;

    public function getKey(): ?string
    {
        return $this->key;
    }

    public function setKey(?string $key): void
    {
        $this->key = $key;
    }
}
