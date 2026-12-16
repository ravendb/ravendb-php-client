<?php

namespace tests\RavenDB\Test\MailingList\_BenjaminTest;

class PersonFace
{
    private ?string $color = null;

    public function getColor(): ?string
    {
        return $this->color;
    }

    public function setColor(?string $color): void
    {
        $this->color = $color;
    }
}
