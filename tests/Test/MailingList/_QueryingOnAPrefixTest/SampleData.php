<?php

namespace tests\RavenDB\Test\MailingList\_QueryingOnAPrefixTest;

class SampleData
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
