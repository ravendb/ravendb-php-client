<?php

namespace tests\RavenDB\Test\MailingList\_QueryingUsingOrTest;

use DateTime;

class Foo
{
    private ?string $id = null;
    private ?DateTime $expirationTime = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getExpirationTime(): ?DateTime
    {
        return $this->expirationTime;
    }

    public function setExpirationTime(?DateTime $expirationTime): void
    {
        $this->expirationTime = $expirationTime;
    }
}
