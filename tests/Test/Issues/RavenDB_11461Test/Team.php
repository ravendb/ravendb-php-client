<?php

namespace tests\RavenDB\Test\Issues\RavenDB_11461Test;

class Team
{
    private bool $green = false;
    private bool $yellow = false;
    private ?string $name = null;

    public function isGreen(): bool
    {
        return $this->green;
    }

    public function setGreen(bool $green): void
    {
        $this->green = $green;
    }

    public function isYellow(): bool
    {
        return $this->yellow;
    }

    public function setYellow(bool $yellow): void
    {
        $this->yellow = $yellow;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }
}
