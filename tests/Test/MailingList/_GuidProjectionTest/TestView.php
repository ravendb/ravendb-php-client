<?php

namespace tests\RavenDB\Test\MailingList\_GuidProjectionTest;

class TestView
{
    private ?string $testField = null;

    public function getTestField(): ?string
    {
        return $this->testField;
    }

    public function setTestField(?string $testField): void
    {
        $this->testField = $testField;
    }
}
