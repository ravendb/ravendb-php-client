<?php

namespace tests\RavenDB\Test\MailingList\_CompoundOrQueryWithOrderByDescendingTest;

class Item
{
    private ?string $myProp = null;

    public function getMyProp(): ?string
    {
        return $this->myProp;
    }

    public function setMyProp(?string $myProp): void
    {
        $this->myProp = $myProp;
    }
}
