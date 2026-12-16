<?php

namespace tests\RavenDB\Test\MailingList\_ProjectioOfMissingPropTest;

class Item
{
    private ?array $tags = null;

    public function getTags(): ?array
    {
        return $this->tags;
    }

    public function setTags(?array $tags): void
    {
        $this->tags = $tags;
    }
}
