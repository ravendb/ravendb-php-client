<?php

namespace tests\RavenDB\Test\Issues\RavenDB_8959Test;

use RavenDB\Documents\Identity\HiLoIdGenerator;

class SingleNodeHiLoIdGenerator extends HiLoIdGenerator
{
    protected function getDocumentIdFromId(int $nextId): string
    {
        return $this->prefix . $nextId;
    }
}
