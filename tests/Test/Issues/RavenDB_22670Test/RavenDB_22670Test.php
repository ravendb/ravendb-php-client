<?php

namespace tests\RavenDB\Test\Issues\RavenDB_22670Test;

use RavenDB\Documents\Session\DocumentQueryInterface;
use RavenDB\Documents\Session\DocumentSessionInterface;
use tests\RavenDB\RemoteTestBase;

class RavenDB_22670Test extends RemoteTestBase
{
    public function testSearchOptionsMustNotEmitTheGroupOperatorInsideTheSubclause(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(Dto::create("test", "the vision point"), "dtos/1");
                $session->store(Dto::create("test", "the vision"), "dtos/2");
                $session->store(Dto::create("test", "point sunset"), "dtos/3");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $s = $store->openSession();
            try {
                $nameIsTest = fn() => self::query($s)->openSubclause()->whereEquals("name", "test")->closeSubclause()->andAlso();

                $cases = [
                    "ticket repro" => [
                        $nameIsTest()
                            ->search("description", "*ion")
                            ->andAlso()
                            ->openSubclause()
                            ->whereExists("description")->andAlso()->not()->search("description", "point")
                            ->orElse()->search("description", "*ion")
                            ->closeSubclause(),
                        "(name = \$p0) and search(description, \$p1) and (exists(description) and not search(description, \$p2) or search(description, \$p3))"
                    ],
                    "And|Not then Guess" => [
                        self::notPointOr($nameIsTest(), "description", "sunset"),
                        "(name = \$p0) and ((exists(description) and not search(description, \$p1)) or search(description, \$p2))"
                    ],
                    "And|Not on another field then Guess" => [
                        self::notPointOr($nameIsTest(), "name", "test"),
                        "(name = \$p0) and ((exists(description) and not search(description, \$p1)) or search(name, \$p2))"
                    ],
                    "no where, Guess then And|Not then Guess" => [
                        self::query($s)
                            ->search("description", "vision")
                            ->andAlso()
                            ->openSubclause()
                            ->whereExists("description")->andAlso()->not()->search("description", "point")
                            ->orElse()->search("description", "sunset")
                            ->closeSubclause(),
                        "search(description, \$p0) and (exists(description) and not search(description, \$p1) or search(description, \$p2))"
                    ],
                    "where and one search" => [
                        $nameIsTest()->search("description", "vision"),
                        "(name = \$p0) and search(description, \$p1)"
                    ],
                    "where and two searches" => [
                        $nameIsTest()
                            ->openSubclause()
                            ->search("description", "vision")->orElse()->search("description", "sunset")
                            ->closeSubclause(),
                        "(name = \$p0) and (search(description, \$p1) or search(description, \$p2))"
                    ],
                    "where and And|Not" => [
                        $nameIsTest()
                            ->openSubclause()
                            ->whereExists("description")->andAlso()->not()->search("description", "point")
                            ->closeSubclause(),
                        "(name = \$p0) and (exists(description) and not search(description, \$p1))"
                    ],
                    "Guess then And|Not" => [
                        $nameIsTest()->search("description", "vision")->andAlso()->not()->search("description", "point"),
                        "(name = \$p0) and search(description, \$p1) and not search(description, \$p2)"
                    ],
                    "search then where" => [
                        self::query($s)->search("description", "vision")->andAlso()->openSubclause()->whereEquals("name", "test")->closeSubclause(),
                        "search(description, \$p0) and (name = \$p1)"
                    ],
                ];

                foreach ($cases as $name => [$query, $where]) {
                    $this->assertEquals("from 'Dtos' where " . $where, $query->toString(), $name);
                    $query->toList();
                }

                $results = self::notPointOr($nameIsTest(), "description", "sunset")
                    ->waitForNonStaleResults()
                    ->toList();

                $ids = array_map(fn(Dto $d) => $d->getId(), $results);
                sort($ids);
                $this->assertEquals(["dtos/2", "dtos/3"], $ids);
            } finally {
                $s->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function notPointOr(DocumentQueryInterface $query, string $field, string $terms): DocumentQueryInterface
    {
        return $query
            ->openSubclause()
            ->openSubclause()
            ->whereExists("description")->andAlso()->not()->search("description", "point")
            ->closeSubclause()
            ->orElse()->search($field, $terms)
            ->closeSubclause();
    }

    private static function query(DocumentSessionInterface $session): DocumentQueryInterface
    {
        return $session->query(Dto::class);
    }
}
