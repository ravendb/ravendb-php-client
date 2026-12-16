<?php

namespace tests\RavenDB\Test\MailingList\_NullableBoolQueryTest;

class Item
{
    private ?bool $active = null;

    public function getActive(): ?bool
    {
        return $this->active;
    }

    public function setActive(?bool $active): void
    {
        $this->active = $active;
    }
}
