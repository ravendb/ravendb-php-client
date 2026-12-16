<?php

namespace tests\RavenDB\Test\MailingList\_GarrettTest;

class StrategyIndividual
{
    private ?string $otherProp = null;
    private ?array $statistcs = null;

    public function getOtherProp(): ?string
    {
        return $this->otherProp;
    }

    public function setOtherProp(?string $otherProp): void
    {
        $this->otherProp = $otherProp;
    }

    public function getStatistcs(): ?array
    {
        return $this->statistcs;
    }

    public function setStatistcs(?array $statistcs): void
    {
        $this->statistcs = $statistcs;
    }
}
