<?php

namespace tests\RavenDB\Test\Bugs\_RangeQueriesTest;

use RavenDB\Documents\DocumentStoreInterface;
use tests\RavenDB\RemoteTestBase;

class RangeQueriesTest extends RemoteTestBase
{
    public function testLinqTranslateCorrectly(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $indexQuery = $session->query(WithInteger::class)
                    ->whereGreaterThan("sequence", 150)
                    ->andAlso()
                    ->whereLessThan("sequence", 300)
                    ->getIndexQuery();

                $this->assertEquals("from 'WithIntegers' where sequence > \$p0 and sequence < \$p1", $indexQuery->getQuery());
                $this->assertEquals(150, $indexQuery->getQueryParameters()["p0"]);
                $this->assertEquals(300, $indexQuery->getQueryParameters()["p1"]);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanQueryOnRangeEqualsInt(): void
    {
        $this->assertRangeQueryFindsBoth(WithInteger::class, "whereGreaterThanOrEqual", 1);
    }

    public function testCanQueryOnRangeEqualsLong(): void
    {
        $this->assertRangeQueryFindsBoth(WithLong::class, "whereGreaterThanOrEqual", 1);
    }

    public function testCanQueryOnRangeInt(): void
    {
        $this->assertRangeQueryFindsBoth(WithInteger::class, "whereGreaterThan", 0);
    }

    public function testCanQueryOnRangeLong(): void
    {
        $this->assertRangeQueryFindsBoth(WithLong::class, "whereGreaterThan", 0);
    }

    private function assertRangeQueryFindsBoth(string $className, string $operator, int $value): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeSequences($store, $className);

            $session = $store->openSession();
            try {
                $results = $session->query($className)
                    ->$operator("sequence", $value)
                    ->toArray();

                $this->assertCount(2, $results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storeSequences(DocumentStoreInterface $store, string $className): void
    {
        $session = $store->openSession();
        try {
            foreach ([1, 2] as $sequence) {
                $entity = new $className();
                $entity->setSequence($sequence);
                $session->store($entity);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
