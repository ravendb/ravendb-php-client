<?php

namespace tests\RavenDB\Test\MailingList\_Troy2Test;

class PasswordOnly
{
    private ?string $password = null;

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): void
    {
        $this->password = $password;
    }
}
