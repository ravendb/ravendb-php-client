<?php

namespace tests\RavenDB\Test\Issues\RavenDB_15049Test;

use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Exceptions\IllegalStateException;
use tests\RavenDB\RemoteTestBase;

class RavenDB_15049Test extends RemoteTestBase
{
    public function testShouldThrowWhenIndexMapFunctionsHaveDifferentSourceTypes(): void
    {
        $indexDefinition = new IndexDefinition();
        $indexDefinition->setName("MyIndex");
        $indexDefinition->setMaps([
            "from doc in docs.Companies select new { Name = doc.Name }",
            "from counter in counters.Companies select new { Name = counter.Value }",
        ]);

        $this->expectException(IllegalStateException::class);
        $this->expectExceptionMessage("Index definition cannot contain maps with different source types.");

        $indexDefinition->getSourceType();
    }
}
