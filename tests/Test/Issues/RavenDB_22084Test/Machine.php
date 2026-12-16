<?php

namespace tests\RavenDB\Test\Issues\RavenDB_22084Test;

class Machine
{
    private array $checks = [];

    public static function create(): Machine
    {
        $machine = new Machine();
        $machine->setChecks([Parts::Engine->name => Status::Good, Parts::Gears->name => Status::Good]);
        return $machine;
    }

    public function getChecks(): array
    {
        return $this->checks;
    }

    public function setChecks(array $checks): void
    {
        $this->checks = $checks;
    }
}
