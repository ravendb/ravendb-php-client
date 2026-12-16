<?php

namespace tests\RavenDB\Test\MailingList\_JohanNilssonTest;

interface DomainObjectInterface extends EntityInterface
{
    public function getImportantProperty(): ?string;
}
