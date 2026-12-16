<?php

namespace tests\RavenDB\Test\MailingList\_StrangeSelectBehaviourInQueryTest;

class SelectListItem
{
    private ?string $text = null;
    private ?string $value = null;

    public function getText(): ?string
    {
        return $this->text;
    }

    public function setText(?string $text): void
    {
        $this->text = $text;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(?string $value): void
    {
        $this->value = $value;
    }
}
