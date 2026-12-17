<?php

namespace tests\RavenDB\Test\Querying\Where\_WhereClauseTest;

use Closure;
use DateTime;
use RavenDB\Documents\Session\DocumentQueryInterface;
use RavenDB\Documents\Session\DocumentSessionInterface;
use tests\RavenDB\RemoteTestBase;

class WhereClauseTest extends RemoteTestBase
{
    private function assertQuery(Closure $buildQuery, string $expectedQuery, array $expectedParameters = []): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                /** @var DocumentQueryInterface $query */
                $query = $buildQuery($session);

                $indexQuery = $query->getIndexQuery();
                $this->assertEquals($expectedQuery, $indexQuery->getQuery());
                $this->assertSame($expectedParameters, $indexQuery->getQueryParameters()->getArrayCopy());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function users(DocumentSessionInterface $session): DocumentQueryInterface
    {
        return $session->query(IndexedUser::class);
    }

    public function testHandlesNegative(): void
    {
        $this->assertQuery(
            fn($s) => self::users($s)->whereEquals("isActive", false),
            "from 'IndexedUsers' where isActive = \$p0",
            ["p0" => false]
        );
    }

    public function testHandleDoubleRangeSearch(): void
    {
        $min = 1246.434565380224;
        $max = 1246.434565380226;

        $this->assertQuery(
            fn($s) => self::users($s)->whereBetween("rate", $min, $max),
            "from 'IndexedUsers' where rate between \$p0 and \$p1",
            ["p0" => $min, "p1" => $max]
        );
    }

    public function testStartsWith(): void
    {
        $this->assertQuery(
            fn($s) => self::users($s)->whereStartsWith("name", "foo"),
            "from 'IndexedUsers' where startsWith(name, \$p0)",
            ["p0" => "foo"]
        );
    }

    public function testStartsWithNegated(): void
    {
        $this->assertQuery(
            fn($s) => self::users($s)->not()->whereStartsWith("name", "foo"),
            "from 'IndexedUsers' where exists(name) and not startsWith(name, \$p0)",
            ["p0" => "foo"]
        );
    }

    public function testBracesOverrideOperatorPrecedenceThirdMethod(): void
    {
        $this->assertQuery(
            fn($s) => self::users($s)
                ->whereEquals("name", "ayende")
                ->andAlso(true)
                ->openSubclause()
                ->whereEquals("name", "rob")
                ->orElse()
                ->whereEquals("name", "dave")
                ->closeSubclause(),
            "from 'IndexedUsers' where (name = \$p0) and (name = \$p1 or name = \$p2)",
            ["p0" => "ayende", "p1" => "rob", "p2" => "dave"]
        );
    }

    public function testCanUnderstandSimpleEquality(): void
    {
        $this->assertQuery(
            fn($s) => self::users($s)->whereEquals("name", "ayende"),
            "from 'IndexedUsers' where name = \$p0",
            ["p0" => "ayende"]
        );
    }

    public function testCanUnderstandSimpleEqualityWithVariable(): void
    {
        $ayende = "ayende" . 1;

        $this->assertQuery(
            fn($s) => self::users($s)->whereEquals("name", $ayende),
            "from 'IndexedUsers' where name = \$p0",
            ["p0" => "ayende1"]
        );
    }

    public function testNoOpShouldProduceEmptyString(): void
    {
        $this->assertQuery(
            fn($s) => self::users($s),
            "from 'IndexedUsers'"
        );
    }

    public function testCanUnderstandAnd(): void
    {
        $this->assertQuery(
            fn($s) => self::users($s)
                ->whereEquals("name", "ayende")
                ->andAlso()
                ->whereEquals("email", "ayende@ayende.com"),
            "from 'IndexedUsers' where name = \$p0 and email = \$p1",
            ["p0" => "ayende", "p1" => "ayende@ayende.com"]
        );
    }

    public function testCanUnderstandOr(): void
    {
        $this->assertQuery(
            fn($s) => self::users($s)
                ->whereEquals("name", "ayende")
                ->orElse()
                ->whereEquals("email", "ayende@ayende.com"),
            "from 'IndexedUsers' where name = \$p0 or email = \$p1",
            ["p0" => "ayende", "p1" => "ayende@ayende.com"]
        );
    }

    public function testWithNoBracesOperatorPrecedenceIsHonored(): void
    {
        $this->assertQuery(
            fn($s) => self::users($s)
                ->openSubclause()
                ->whereEquals("name", "ayende")
                ->andAlso()
                ->whereEquals("name", "rob")
                ->closeSubclause()
                ->orElse()
                ->whereEquals("name", "dave"),
            "from 'IndexedUsers' where (name = \$p0 and name = \$p1) or name = \$p2",
            ["p0" => "ayende", "p1" => "rob", "p2" => "dave"]
        );
    }

    public function testBracesOverrideOperatorPrecedence(): void
    {
        $this->assertQuery(
            fn($s) => self::users($s)
                ->whereEquals("name", "ayende")
                ->andAlso()
                ->openSubclause()
                ->whereEquals("name", "rob")
                ->orElse()
                ->whereEquals("name", "dave")
                ->closeSubclause(),
            "from 'IndexedUsers' where name = \$p0 and (name = \$p1 or name = \$p2)",
            ["p0" => "ayende", "p1" => "rob", "p2" => "dave"]
        );
    }

    public function testNegatingSubClauses(): void
    {
        $this->assertQuery(
            fn($s) => self::users($s)
                ->not()
                ->openSubclause()
                ->whereEquals("isPublished", true)
                ->andAlso()
                ->whereEquals("tags.length", 0)
                ->closeSubclause(),
            "from 'IndexedUsers' where true and not (isPublished = \$p0 and tags.length = \$p1)",
            ["p0" => true, "p1" => 0]
        );
    }

    public function testCanUnderstandLessThan(): void
    {
        $date = new DateTime("2010-05-15");

        $this->assertQuery(
            fn($s) => self::users($s)->whereLessThan("birthday", $date),
            "from 'IndexedUsers' where birthday < \$p0",
            ["p0" => $date]
        );
    }

    public function testCanUnderstandEqualOnDate(): void
    {
        $date = new DateTime("2010-05-15");

        $this->assertQuery(
            fn($s) => self::users($s)->whereEquals("birthday", $date),
            "from 'IndexedUsers' where birthday = \$p0",
            ["p0" => $date]
        );
    }

    public function testCanUnderstandLessThanOrEqualsTo(): void
    {
        $date = new DateTime("2010-05-15");

        $this->assertQuery(
            fn($s) => self::users($s)->whereLessThanOrEqual("birthday", $date),
            "from 'IndexedUsers' where birthday <= \$p0",
            ["p0" => $date]
        );
    }

    public function testCanUnderstandGreaterThan(): void
    {
        $date = new DateTime("2010-05-15");

        $this->assertQuery(
            fn($s) => self::users($s)->whereGreaterThan("birthday", $date),
            "from 'IndexedUsers' where birthday > \$p0",
            ["p0" => $date]
        );
    }

    public function testCanUnderstandGreaterThanOrEqualsTo(): void
    {
        $date = new DateTime("2010-05-15");

        $this->assertQuery(
            fn($s) => self::users($s)->whereGreaterThanOrEqual("birthday", $date),
            "from 'IndexedUsers' where birthday >= \$p0",
            ["p0" => $date]
        );
    }

    public function testCanUnderstandProjectionOfOneField(): void
    {
        $date = new DateTime("2010-05-15");

        $this->assertQuery(
            fn($s) => self::users($s)
                ->whereGreaterThanOrEqual("birthday", $date)
                ->selectFields(null, "name"),
            "from 'IndexedUsers' where birthday >= \$p0 select name",
            ["p0" => $date]
        );
    }

    public function testCanUnderstandProjectionOfMultipleFields(): void
    {
        $date = new DateTime("2010-05-15");

        $this->assertQuery(
            fn($s) => self::users($s)
                ->whereGreaterThanOrEqual("birthday", $date)
                ->selectFields(IndexedUser::class, "name", "age"),
            "from 'IndexedUsers' where birthday >= \$p0 select name, age",
            ["p0" => $date]
        );
    }

    public function testCanUnderstandSimpleEqualityOnInt(): void
    {
        $this->assertQuery(
            fn($s) => self::users($s)->whereEquals("age", 3),
            "from 'IndexedUsers' where age = \$p0",
            ["p0" => 3]
        );
    }

    public function testCanUnderstandGreaterThanOnInt(): void
    {
        $this->assertQuery(
            fn($s) => self::users($s)->whereGreaterThan("age", 3),
            "from 'IndexedUsers' where age > \$p0",
            ["p0" => 3]
        );
    }

    public function testCanChainMultipleWhereClauses(): void
    {
        $this->assertQuery(
            fn($s) => self::users($s)
                ->whereEquals("age", 3)
                ->andAlso(true)
                ->openSubclause()
                ->whereEquals("name", "ayende")
                ->closeSubclause(),
            "from 'IndexedUsers' where (age = \$p0) and (name = \$p1)",
            ["p0" => 3, "p1" => "ayende"]
        );
    }

    public function testCanUnderstandSimpleAnyDynamic(): void
    {
        $this->assertQuery(
            fn($s) => self::users($s)->whereEquals("properties[].key", "first"),
            "from 'IndexedUsers' where properties[].key = \$p0",
            ["p0" => "first"]
        );
    }

    public function testCanUnderstandSimpleAnyStatic(): void
    {
        $this->assertQuery(
            fn($s) => $s->advanced()->documentQuery(IndexedUser::class, "static")->whereEquals("properties_key", "first"),
            "from index 'static' where properties_key = \$p0",
            ["p0" => "first"]
        );
    }

    public function testAnyOnCollection(): void
    {
        $this->assertQuery(
            fn($s) => self::users($s)->whereExists("properties"),
            "from 'IndexedUsers' where exists(properties)"
        );
    }

    public function testAnyOnCollectionEqFalse(): void
    {
        $this->assertQuery(
            fn($s) => self::users($s)->not()->whereExists("properties"),
            "from 'IndexedUsers' where true and not exists(properties)"
        );
    }

    public function testWillWrapLuceneSaveKeywordNot(): void
    {
        $this->assertQuery(
            fn($s) => self::users($s)->whereEquals("name", "NOT"),
            "from 'IndexedUsers' where name = \$p0",
            ["p0" => "NOT"]
        );
    }

    public function testWillWrapLuceneSaveKeywordOr(): void
    {
        $this->assertQuery(
            fn($s) => self::users($s)->whereEquals("name", "OR"),
            "from 'IndexedUsers' where name = \$p0",
            ["p0" => "OR"]
        );
    }

    public function testWillWrapLuceneSaveKeywordAnd(): void
    {
        $this->assertQuery(
            fn($s) => self::users($s)->whereEquals("name", "AND"),
            "from 'IndexedUsers' where name = \$p0",
            ["p0" => "AND"]
        );
    }

    public function testWillNotWrapCaseNotMatchedLuceneSaveKeywordAnd(): void
    {
        $this->assertQuery(
            fn($s) => self::users($s)->whereEquals("name", "And"),
            "from 'IndexedUsers' where name = \$p0",
            ["p0" => "And"]
        );
    }
}
