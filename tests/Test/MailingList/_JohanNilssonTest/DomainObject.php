<?php

namespace tests\RavenDB\Test\MailingList\_JohanNilssonTest;

class DomainObject implements DomainObjectInterface
{
    private ?string $Id2 = null;
    private ?string $importantProperty = null;

    public function getId2(): ?string
    {
        return $this->Id2;
    }

    public function setId2(?string $id2): void
    {
        $this->Id2 = $id2;
    }

    public function getImportantProperty(): ?string
    {
        return $this->importantProperty;
    }

    public function setImportantProperty(?string $importantProperty): void
    {
        $this->importantProperty = $importantProperty;
    }
}
