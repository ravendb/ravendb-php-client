<?php

namespace tests\RavenDB\Test\Issues\RavenDB_22323Test;

use RavenDB\Documents\Session\DocumentQueryInterface;
use RavenDB\Documents\Session\DocumentSessionInterface;
use tests\RavenDB\RemoteTestBase;

class RavenDB_22323Test extends RemoteTestBase
{
    public function testParenthesesWhenUsingSearchAndWhereClause(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $categoryAOrB = fn(DocumentQueryInterface $q) => $q
                    ->openSubclause()
                    ->whereEquals("category", "A")
                    ->orElse()
                    ->whereEquals("category", "B")
                    ->closeSubclause();

                $this->assertWhere("(category = \$p0 or category = \$p1) and search(name, \$p2)",
                    $categoryAOrB(self::query($session))
                        ->andAlso()->search("name", "Peter*"));

                $this->assertWhere("search(name, \$p0) and (category = \$p1 or category = \$p2)",
                    $categoryAOrB(self::query($session)->search("name", "Peter*")->andAlso()));

                $this->assertWhere("category = \$p0 or category = \$p1",
                    self::query($session)->whereEquals("category", "A")->orElse()->whereEquals("category", "B"));

                $this->assertWhere("category = \$p0",
                    self::query($session)->whereEquals("category", "A"));

                $this->assertWhere("(category = \$p0) and (name = \$p1)",
                    self::query($session)
                        ->openSubclause()->whereEquals("category", "A")->closeSubclause()
                        ->andAlso()
                        ->openSubclause()->whereEquals("name", "aaa")->closeSubclause());

                $this->assertWhere("(category = \$p0) and search(name, \$p1)",
                    self::query($session)
                        ->openSubclause()->whereEquals("category", "A")->closeSubclause()
                        ->andAlso()->search("name", "Peter*"));

                $this->assertWhere("search(name, \$p0) or search(category, \$p1) and (category = \$p2 or category = \$p3) and search(surname, \$p4)",
                    $categoryAOrB(self::query($session)
                        ->search("name", "Peter*")
                        ->orElse()->search("category", "A")
                        ->andAlso())
                        ->andAlso()->search("surname", "DDD"));

                $this->assertWhere("(category = \$p0 or category = \$p1) and search(name, \$p2) or search(category, \$p3) and search(surname, \$p4)",
                    $categoryAOrB(self::query($session))
                        ->andAlso()->search("name", "Peter*")
                        ->orElse()->search("category", "A")
                        ->andAlso()->search("surname", "DDD"));

                $this->assertWhere("search(name, \$p0) and (category = \$p1) and search(category, \$p2)",
                    self::query($session)
                        ->search("name", "Peter*")
                        ->andAlso()
                        ->openSubclause()->whereEquals("category", "A")->closeSubclause()
                        ->andAlso()->search("category", "A"));

                $this->assertWhere("(name = \$p0) and search(name, \$p1) and (category = \$p2)",
                    self::query($session)
                        ->openSubclause()->whereEquals("name", "Peter")->closeSubclause()
                        ->andAlso()->search("name", "Peter*")
                        ->andAlso()
                        ->openSubclause()->whereEquals("category", "A")->closeSubclause());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function assertWhere(string $where, DocumentQueryInterface $query): void
    {
        $this->assertEquals("from index 'DummyIndex' where " . $where, $query->toString());
    }

    private static function query(DocumentSessionInterface $session): DocumentQueryInterface
    {
        return $session->advanced()->documentQuery(Dto::class, DummyIndex::class);
    }
}
