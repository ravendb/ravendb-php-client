<?php

namespace tests\RavenDB\Test\MailingList\_SkippedResultsTest;

use DateTime;

class Category
{
    private ?string $name = null;
    private ?DateTime $effectiveFrom = null;
    private ?DateTime $effectiveThrough = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getEffectiveFrom(): ?DateTime
    {
        return $this->effectiveFrom;
    }

    public function setEffectiveFrom(?DateTime $effectiveFrom): void
    {
        $this->effectiveFrom = $effectiveFrom;
    }

    public function getEffectiveThrough(): ?DateTime
    {
        return $this->effectiveThrough;
    }

    public function setEffectiveThrough(?DateTime $effectiveThrough): void
    {
        $this->effectiveThrough = $effectiveThrough;
    }
}
