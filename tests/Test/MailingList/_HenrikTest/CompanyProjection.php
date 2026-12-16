<?php

namespace tests\RavenDB\Test\MailingList\_HenrikTest;

class CompanyProjection
{
    private ?string $name = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }
}
