<?php

namespace tests\RavenDB\Test\MailingList\_AaronStTest;

class TesterInfo
{
    private ?string $anonymousId = null;

    public function getAnonymousId(): ?string
    {
        return $this->anonymousId;
    }

    public function setAnonymousId(?string $anonymousId): void
    {
        $this->anonymousId = $anonymousId;
    }
}
