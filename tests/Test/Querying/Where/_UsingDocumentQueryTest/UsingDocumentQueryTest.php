<?php

namespace tests\RavenDB\Test\Querying\Where\_UsingDocumentQueryTest;

use Closure;
use RavenDB\Documents\Session\DocumentQueryInterface;
use RavenDB\Type\Collection;
use tests\RavenDB\RemoteTestBase;
use tests\RavenDB\Test\Querying\Where\_WhereClauseTest\IndexedUser;

class UsingDocumentQueryTest extends RemoteTestBase
{
    private function assertQuery(Closure $filter, string $expectedQuery, array $expectedParameters = []): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                /** @var DocumentQueryInterface $query */
                $query = $filter($session->advanced()->documentQuery(IndexedUser::class, "IndexName"));

                $this->assertEquals($expectedQuery, $query->toString());
                $parameters = array_map(
                    fn($value) => $value instanceof Collection ? $value->getArrayCopy() : $value,
                    $query->getIndexQuery()->getQueryParameters()->getArrayCopy()
                );
                $this->assertSame($expectedParameters, $parameters);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanUnderstandSimpleEquality(): void
    {
        $this->assertQuery(
            fn(DocumentQueryInterface $q) => $q->whereEquals("name", "ayende", true),
            "from index 'IndexName' where exact(name = \$p0)",
            ["p0" => "ayende"]
        );
    }

    public function testCanUnderstandSimpleContains(): void
    {
        $this->assertQuery(
            fn(DocumentQueryInterface $q) => $q->whereIn("name", ["ayende"]),
            "from index 'IndexName' where name in (\$p0)",
            ["p0" => ["ayende"]]
        );
    }

    public function testCanUnderstandArrayContains(): void
    {
        $this->assertQuery(
            fn(DocumentQueryInterface $q) => $q->whereIn("name", ["ryan", "heath"]),
            "from index 'IndexName' where name in (\$p0)",
            ["p0" => ["ryan", "heath"]]
        );
    }

    public function testCanUnderstandArrayContainsWithPhrase(): void
    {
        $this->assertQuery(
            fn(DocumentQueryInterface $q) => $q->whereIn("name", ["ryan", "heath here"]),
            "from index 'IndexName' where name in (\$p0)",
            ["p0" => ["ryan", "heath here"]]
        );
    }

    public function testCanUnderstandArrayContainsWithZeroElements(): void
    {
        $this->assertQuery(
            fn(DocumentQueryInterface $q) => $q->whereIn("name", []),
            "from index 'IndexName' where name in (\$p0)",
            ["p0" => []]
        );
    }

    public function testCanUnderstandEnumerableContains(): void
    {
        $this->assertQuery(
            fn(DocumentQueryInterface $q) => $q->whereIn("name", Collection::fromArray(["ryan", "heath"])),
            "from index 'IndexName' where name in (\$p0)",
            ["p0" => ["ryan", "heath"]]
        );
    }

    public function testNoOpShouldProduceEmptyString(): void
    {
        $this->assertQuery(
            fn(DocumentQueryInterface $q) => $q,
            "from index 'IndexName'"
        );
    }
}
