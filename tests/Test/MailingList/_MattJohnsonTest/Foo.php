<?php

namespace tests\RavenDB\Test\MailingList\_MattJohnsonTest;

class Foo
{
    private ?string $id = null;
    private ?float $decimal = null;
    private ?float $double = null;
    private ?int $integer = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getDecimal(): ?float
    {
        return $this->decimal;
    }

    public function setDecimal(?float $decimal): void
    {
        $this->decimal = $decimal;
    }

    public function getDouble(): ?float
    {
        return $this->double;
    }

    public function setDouble(?float $double): void
    {
        $this->double = $double;
    }

    public function getInteger(): ?int
    {
        return $this->integer;
    }

    public function setInteger(?int $integer): void
    {
        $this->integer = $integer;
    }
}
