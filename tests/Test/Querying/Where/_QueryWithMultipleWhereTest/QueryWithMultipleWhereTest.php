<?php

namespace tests\RavenDB\Test\Querying\Where\_QueryWithMultipleWhereTest;

use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class QueryWithMultipleWhereTest extends RemoteTestBase
{
    public function testShouldGenerateProperPrecedence(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $query = $session->query(User::class)
                    ->whereEquals("id", "1")
                    ->orElse()
                    ->whereEquals("id", "2")
                    ->orElse()
                    ->whereEquals("id", "3")
                    ->andAlso(true)
                    ->openSubclause()
                    ->whereEquals("age", 19)
                    ->closeSubclause();

                $indexQuery = $query->getIndexQuery();

                $this->assertEquals("from 'Users' where (id() = \$p0 or id() = \$p1 or id() = \$p2) and (age = \$p3)", $indexQuery->getQuery());
                $this->assertSame(["p0" => "1", "p1" => "2", "p2" => "3", "p3" => 19], $indexQuery->getQueryParameters()->getArrayCopy());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
