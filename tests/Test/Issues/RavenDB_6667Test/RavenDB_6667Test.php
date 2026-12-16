<?php

namespace tests\RavenDB\Test\Issues\RavenDB_6667Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_6667Test extends RemoteTestBase
{
    public function testCanQueryWithContainsOnIList(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new Authors_ByNameAndBooks())->execute($store);

            $session = $store->openSession();
            try {
                $results = $session->query(Author::class, Authors_ByNameAndBooks::class)
                    ->whereEquals("name", "Andrzej Sapkowski")
                    ->orElse()
                    ->whereEquals("books", "The Witcher")
                    ->toList();

                $this->assertEmpty($results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
