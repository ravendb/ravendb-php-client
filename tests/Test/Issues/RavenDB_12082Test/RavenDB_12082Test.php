<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12082Test;

use PHPUnit\Framework\TestCase;

class RavenDB_12082Test extends TestCase
{
    public function testCanConfigureIndexViaAbstractIndexCreationTask(): void
    {
        $definition = (new Index1())->createIndexDefinition();

        $this->assertEquals("55", $definition->getConfiguration()["Indexing.MapTimeoutInSec"]);
    }
}
