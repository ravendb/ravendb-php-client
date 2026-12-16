<?php

namespace tests\RavenDB\Test\MailingList\_CompoundOrQueryWithOrderByDescendingTest;

use DateTimeInterface;

class MyDoc
{
    private ?string $foo = null;
    private ?DateTimeInterface $createdDate = null;
    private ?array $itemListOne = null;
    private ?array $itemListTwo = null;
    private ?array $itemListThree = null;
    private ?array $itemListFour = null;

    public function getFoo(): ?string
    {
        return $this->foo;
    }

    public function setFoo(?string $foo): void
    {
        $this->foo = $foo;
    }

    public function getCreatedDate(): ?DateTimeInterface
    {
        return $this->createdDate;
    }

    public function setCreatedDate(?DateTimeInterface $createdDate): void
    {
        $this->createdDate = $createdDate;
    }

    public function getItemListOne(): ?array
    {
        return $this->itemListOne;
    }

    public function setItemListOne(?array $itemListOne): void
    {
        $this->itemListOne = $itemListOne;
    }

    public function getItemListTwo(): ?array
    {
        return $this->itemListTwo;
    }

    public function setItemListTwo(?array $itemListTwo): void
    {
        $this->itemListTwo = $itemListTwo;
    }

    public function getItemListThree(): ?array
    {
        return $this->itemListThree;
    }

    public function setItemListThree(?array $itemListThree): void
    {
        $this->itemListThree = $itemListThree;
    }

    public function getItemListFour(): ?array
    {
        return $this->itemListFour;
    }

    public function setItemListFour(?array $itemListFour): void
    {
        $this->itemListFour = $itemListFour;
    }
}
