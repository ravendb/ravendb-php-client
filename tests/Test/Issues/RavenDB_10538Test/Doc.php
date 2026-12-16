<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10538Test;

use DateTime;

class Doc
{
    private ?string $id = null;
    private ?DateTime $dateVal = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getDateVal(): ?DateTime
    {
        return $this->dateVal;
    }

    public function setDateVal(?DateTime $dateVal): void
    {
        $this->dateVal = $dateVal;
    }
}
