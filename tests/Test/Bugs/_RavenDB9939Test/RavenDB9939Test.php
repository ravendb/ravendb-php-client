<?php

namespace tests\RavenDB\Test\Bugs\_RavenDB9939Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB9939Test extends RemoteTestBase
{
    public function testCanQueryUsingInOnEnumerable(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $testDocs = $session->query(TestDoc::class)
                    ->whereIn("id", ["5", "7"])
                    ->toList();

                $this->assertEmpty($testDocs);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
