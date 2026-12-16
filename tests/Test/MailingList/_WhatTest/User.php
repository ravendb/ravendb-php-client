<?php

namespace tests\RavenDB\Test\MailingList\_WhatTest;

class User
{
    private ?string $id = null;
    private ?PersonName $name = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getName(): ?PersonName
    {
        return $this->name;
    }

    public function setName(?PersonName $name): void
    {
        $this->name = $name;
    }
}
