<?php

namespace tests\RavenDB\Test\MailingList\_DecimalQueriesTest;

class Money
{
    private ?float $amount = null;

    public function getAmount(): ?float
    {
        return $this->amount;
    }

    public function setAmount(?float $amount): void
    {
        $this->amount = $amount;
    }
}
