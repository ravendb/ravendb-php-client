<?php

namespace tests\RavenDB\Test\MailingList\_QueryNotAnyTest;

class Role
{
    private ?UserType $type = null;

    public function getType(): ?UserType
    {
        return $this->type;
    }

    public function setType(?UserType $type): void
    {
        $this->type = $type;
    }
}
