<?php

namespace tests\RavenDB\Test\Querying\Where\_IsNullOrEmptyTest;

use Closure;
use RavenDB\Documents\Session\DocumentQueryInterface;
use tests\RavenDB\RemoteTestBase;

class IsNullOrEmptyTest extends RemoteTestBase
{
    private function assertCountOfQuery(Closure $filter, string $expectedQuery, int $expectedCount): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new TestDoc("Has some content"));
                $session->store(new TestDoc(""));
                $session->store(new TestDoc(null));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                /** @var DocumentQueryInterface $query */
                $query = $filter($session->query(TestDoc::class)->waitForNonStaleResults());

                $indexQuery = $query->getIndexQuery();
                $this->assertEquals($expectedQuery, $indexQuery->getQuery());
                $this->assertSame(["p0" => null, "p1" => ""], $indexQuery->getQueryParameters()->getArrayCopy());

                $this->assertEquals($expectedCount, $query->count());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testIsNullOrEmptyEqTrue(): void
    {
        $this->assertCountOfQuery(
            fn(DocumentQueryInterface $q) => $q
                ->openSubclause()
                ->whereEquals("someProperty", null)
                ->orElse()
                ->whereEquals("someProperty", "")
                ->closeSubclause(),
            "from 'TestDocs' where (someProperty = \$p0 or someProperty = \$p1)",
            2
        );
    }

    public function testIsNullOrEmptyNegated(): void
    {
        $this->assertCountOfQuery(
            fn(DocumentQueryInterface $q) => $q
                ->not()
                ->openSubclause()
                ->whereEquals("someProperty", null)
                ->orElse()
                ->whereEquals("someProperty", "")
                ->closeSubclause(),
            "from 'TestDocs' where true and not (someProperty = \$p0 or someProperty = \$p1)",
            1
        );
    }

    public function testWithAny(): void
    {
        $this->assertCountOfQuery(
            fn(DocumentQueryInterface $q) => $q
                ->openSubclause()
                ->whereNotEquals("someProperty", null)
                ->andAlso()
                ->whereNotEquals("someProperty", "")
                ->closeSubclause(),
            "from 'TestDocs' where (someProperty != \$p0 and someProperty != \$p1)",
            1
        );
    }

    public function testWithAnyEqFalse(): void
    {
        $this->assertCountOfQuery(
            fn(DocumentQueryInterface $q) => $q
                ->not()
                ->openSubclause()
                ->whereNotEquals("someProperty", null)
                ->andAlso()
                ->whereNotEquals("someProperty", "")
                ->closeSubclause(),
            "from 'TestDocs' where true and not (someProperty != \$p0 and someProperty != \$p1)",
            2
        );
    }
}
