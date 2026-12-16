<?php

namespace tests\RavenDB\Test\Issues\RavenDB_8959Test;

use RavenDB\Documents\Identity\MultiDatabaseHiLoIdGenerator;
use RavenDB\Documents\Identity\MultiTypeHiLoIdGenerator;

class SingleNodeMultiDatabaseHiLoIdGenerator extends MultiDatabaseHiLoIdGenerator
{
    public function generateMultiTypeHiLoFunc(?string $database): MultiTypeHiLoIdGenerator
    {
        return new SingleNodeMultiTypeHiLoIdGenerator($this->store, $database);
    }
}
