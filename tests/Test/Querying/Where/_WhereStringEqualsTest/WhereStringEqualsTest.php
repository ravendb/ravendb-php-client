<?php

namespace tests\RavenDB\Test\Querying\Where\_WhereStringEqualsTest;

use RavenDB\Documents\DocumentStoreInterface;
use tests\RavenDB\RemoteTestBase;

class WhereStringEqualsTest extends RemoteTestBase
{
    private static function fill(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            $session->store(new MyEntity("Some data"));
            $session->store(new MyEntity("Some DATA"));
            $session->store(new MyEntity("Some other data"));
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    public function testQueryStringCaseSensitiveShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::fill($store);

            $session = $store->openSession();
            try {
                $query = $session->query(MyEntity::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("stringData", "Some data", true);

                $this->assertEquals("from 'MyEntities' where exact(stringData = \$p0)", $query->toString());

                $result = $query->toList();
                $this->assertCount(1, $result);
                $this->assertEquals("Some data", $result[0]->getStringData());

                $this->assertEquals(1, $query->count());
                $this->assertEquals("Some data", $query->first()->getStringData());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testQueryStringIgnoreCaseShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::fill($store);

            $session = $store->openSession();
            try {
                $count = $session->query(MyEntity::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("stringData", "Some data")
                    ->count();

                $this->assertEquals(2, $count);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
