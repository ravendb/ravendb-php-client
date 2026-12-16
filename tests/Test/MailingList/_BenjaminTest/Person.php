<?php

namespace tests\RavenDB\Test\MailingList\_BenjaminTest;

class Person
{
    private ?PersonFace $face = null;

    public function getFace(): ?PersonFace
    {
        return $this->face;
    }

    public function setFace(?PersonFace $face): void
    {
        $this->face = $face;
    }
}
