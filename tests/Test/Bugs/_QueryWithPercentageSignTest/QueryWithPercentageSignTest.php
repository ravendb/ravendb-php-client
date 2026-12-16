<?php

namespace tests\RavenDB\Test\Bugs\_QueryWithPercentageSignTest;

use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Operations\Indexes\PutIndexesOperation;
use RavenDB\Documents\Queries\Query;
use tests\RavenDB\RemoteTestBase;

class QueryWithPercentageSignTest extends RemoteTestBase
{
    public function testCanQueryUsingPercentageSign(): void
    {
        $store = $this->getDocumentStore();
        try {
            $indexDefinition = new IndexDefinition();
            $indexDefinition->setName("Tags/Count");
            $indexDefinition->setMaps(["from tag in docs.Tags select new { tag.name, tag.userId }"]);
            $store->maintenance()->send(new PutIndexesOperation($indexDefinition));

            $session = $store->openSession();
            try {
                $tagCount = $session->query(TagCount::class, Query::index("Tags/Count"))
                    ->whereEquals("name", "24%")
                    ->andAlso()
                    ->whereEquals("userId", "users/1")
                    ->firstOrDefault();

                $this->assertNull($tagCount);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
