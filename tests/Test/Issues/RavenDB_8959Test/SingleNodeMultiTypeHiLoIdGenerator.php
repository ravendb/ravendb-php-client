<?php

namespace tests\RavenDB\Test\Issues\RavenDB_8959Test;

use RavenDB\Documents\Identity\HiLoIdGenerator;
use RavenDB\Documents\Identity\MultiTypeHiLoIdGenerator;

class SingleNodeMultiTypeHiLoIdGenerator extends MultiTypeHiLoIdGenerator
{
    protected function createGeneratorFor(string $tag): HiLoIdGenerator
    {
        $separator = $this->conventions->getIdentityPartsSeparator();
        return new SingleNodeHiLoIdGenerator($tag, $this->store, $this->dbName, $separator);
    }
}
