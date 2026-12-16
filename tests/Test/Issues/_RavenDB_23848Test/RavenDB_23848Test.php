<?php

namespace tests\RavenDB\Test\Issues\_RavenDB_23848Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_23848Test extends RemoteTestBase
{
    public function testShouldGenerateCorrectRqlForContainsAllWithEmptyList(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $rql = $session->advanced()->documentQuery(Course::class)
                    ->whereEquals("ownerId", "test")
                    ->containsAll("tags", [])
                    ->openSubclause()
                    ->whereEquals("status", "Published")
                    ->orElse()
                    ->whereEquals("status", "Draft")
                    ->closeSubclause()
                    ->toString();

                $this->assertEquals('from \'Courses\' where ownerId = $p0 and true and (status = $p1 or status = $p2)', $rql);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
