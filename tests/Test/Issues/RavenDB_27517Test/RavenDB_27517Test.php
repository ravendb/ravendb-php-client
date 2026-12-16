<?php

namespace tests\RavenDB\Test\Issues\RavenDB_27517Test;

use RavenDB\Documents\Session\DocumentQueryInterface;
use RavenDB\Documents\Session\DocumentSessionInterface;
use tests\RavenDB\RemoteTestBase;

class RavenDB_27517Test extends RemoteTestBase
{
    public function testAPredicateOnATerminalOperatorMustNotBindToTheLastClauseOnly(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(Employee::create("n1", "A"));
                $session->store(Employee::create("n2", "A"));
                $session->store(Employee::create("n3", "B"));
                $session->store(Employee::create("zzz", "B"));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $s = $store->openSession();
            try {
                $categoryAOrB = fn() => self::chained($s)
                    ->openSubclause()
                    ->whereEquals("category", "A")
                    ->orElse()
                    ->whereEquals("category", "B")
                    ->closeSubclause();

                $this->assertEquals("from 'Employees' where name != \$p0 and (category = \$p1 or category = \$p2)", $categoryAOrB()->toString());

                $this->assertEquals(3, $categoryAOrB()->count());
                $this->assertEquals(3, $categoryAOrB()->longCount());

                $this->assertEquals("from 'Employees' where name != \$p0 and category = \$p1", self::chained($s)->whereEquals("category", "A")->toString());
            } finally {
                $s->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function chained(DocumentSessionInterface $session): DocumentQueryInterface
    {
        return $session->query(Employee::class)
            ->waitForNonStaleResults()
            ->whereNotEquals("name", "zzz")
            ->andAlso();
    }
}
