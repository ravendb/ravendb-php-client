<?php

namespace tests\RavenDB\Test\Bugs\_QueryByTypeOnlyTest;

use tests\RavenDB\RemoteTestBase;

class QueryByTypeOnlyTest extends RemoteTestBase
{
    public function testQueryOnlyByType(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $products = $session->query(Product::class)
                    ->skip(5)
                    ->take(5)
                    ->toList();

                $this->assertEmpty($products);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
