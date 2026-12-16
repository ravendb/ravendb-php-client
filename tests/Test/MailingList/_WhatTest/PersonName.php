<?php

namespace tests\RavenDB\Test\MailingList\_WhatTest;

class PersonName
{
    private ?string $first = null;
    private ?string $last = null;

    public function getFirst(): ?string
    {
        return $this->first;
    }

    public function setFirst(?string $first): void
    {
        $this->first = $first;
    }

    public function getLast(): ?string
    {
        return $this->last;
    }

    public function setLast(?string $last): void
    {
        $this->last = $last;
    }
}
