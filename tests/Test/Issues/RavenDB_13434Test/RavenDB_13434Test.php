<?php

namespace tests\RavenDB\Test\Issues\RavenDB_13434Test;

use RavenDB\Documents\Queries\SearchOperator;
use RavenDB\Documents\Session\DocumentSessionInterface;
use tests\RavenDB\RemoteTestBase;

class RavenDB_13434Test extends RemoteTestBase
{
    public function testCanUseSplitOptionInSearchQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(GeekPerson::create("One", [1]));
                $session->store(GeekPerson::create("Seven", [7]));
                $session->store(GeekPerson::create("OneTwo", [1, 2]));
                $session->store(GeekPerson::create("OneTwoThree", [1, 2, 3]));
                $session->store(GeekPerson::create("OneTwoThreeFive", [1, 2, 3, 5]));
                $session->store(GeekPerson::create("TwoFive", [2, 5]));
                $session->store(GeekPerson::create("TwoFiveSeven", [2, 5, 7]));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $res = self::search($session, "1 2 3 5", SearchOperator::and());
                $this->assertCount(1, $res);
                $this->assertEquals("OneTwoThreeFive", $res[0]->getName());

                $res = self::search($session, "1 3 5", SearchOperator::and());
                $this->assertCount(1, $res);
                $this->assertEquals("OneTwoThreeFive", $res[0]->getName());

                $res = self::search($session, "1 2 3 5 7", SearchOperator::and());
                $this->assertCount(0, $res);

                $res = self::search($session, "2 9", SearchOperator::or());
                $this->assertCount(5, $res);
                $names = array_map(fn(GeekPerson $p) => $p->getName(), $res);
                $this->assertContains("OneTwo", $names);
                $this->assertContains("OneTwoThree", $names);
                $this->assertContains("OneTwoThreeFive", $names);
                $this->assertContains("TwoFive", $names);
                $this->assertContains("TwoFiveSeven", $names);

                $this->assertCount(7, self::search($session, "8 9 10", SearchOperator::or(), true));
                $this->assertCount(0, self::search($session, "1 2 3 5 7", SearchOperator::or(), true));
                $this->assertCount(7, self::search($session, "1 2 3 5 7", SearchOperator::and(), true));
                $this->assertCount(4, self::search($session, "2 5", SearchOperator::and(), true));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function search(DocumentSessionInterface $session, string $terms, SearchOperator $operator, bool $negate = false): array
    {
        $query = $session->query(GeekPerson::class)->waitForNonStaleResults();
        if ($negate) {
            $query = $query->not();
        }
        return $query->search("favoritePrimes", $terms, $operator)->toList();
    }
}
