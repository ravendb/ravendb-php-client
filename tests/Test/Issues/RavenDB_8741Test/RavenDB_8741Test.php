<?php

namespace tests\RavenDB\Test\Issues\RavenDB_8741Test;

use RavenDB\Documents\Session\DocumentSessionInterface;
use tests\RavenDB\RemoteTestBase;

class RavenDB_8741Test extends RemoteTestBase
{
    public function testCan_group_by_array_and_collection(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(Item::withTags(["a", "c"]));
                $session->store(Item::withTags(["a", "b"]));
                $session->store(Item::withTags(["a", "b"]));
                $session->saveChanges();

                $results = $session->query(Item::class)
                    ->waitForNonStaleResults()
                    ->groupBy("tags")
                    ->selectKey("tags", "tags")
                    ->selectCount()
                    ->orderBy("count")
                    ->ofType(GroupResult::class)
                    ->toList();

                $this->assertCount(2, $results);

                $this->assertEquals(["a", "c"], $results[0]->getTags());
                $this->assertEquals(1, $results[0]->getCount());

                $this->assertEquals(["a", "b"], $results[1]->getTags());
                $this->assertEquals(2, $results[1]->getCount());

                foreach (["tags", "tags2"] as $field) {
                    $results = $this->groupByArrayValues($session, $field);

                    $this->assertCount(3, $results);

                    $this->assertEquals("c", $results[0]->getTag());
                    $this->assertEquals(1, $results[0]->getCount());

                    $this->assertEquals("b", $results[1]->getTag());
                    $this->assertEquals(2, $results[1]->getCount());

                    $this->assertEquals("a", $results[2]->getTag());
                    $this->assertEquals(3, $results[2]->getCount());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCan_group_by_lazy_double_value(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(Item::withDoubleVal(1.1));
                $session->store(Item::withDoubleVal(1.2));
                $session->store(Item::withDoubleVal(1.2));
                $session->saveChanges();

                $results = $session->query(Item::class)
                    ->waitForNonStaleResults()
                    ->groupBy("doubleVal")
                    ->selectKey("doubleVal", "value")
                    ->selectCount()
                    ->orderBy("count")
                    ->ofType(GroupResult::class)
                    ->toList();

                $this->assertCount(2, $results);

                $this->assertEquals(1.1, $results[0]->getValue());
                $this->assertEquals(1, $results[0]->getCount());

                $this->assertEquals(1.2, $results[1]->getValue());
                $this->assertEquals(2, $results[1]->getCount());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function groupByArrayValues(DocumentSessionInterface $session, string $field): array
    {
        return $session->query(Item::class)
            ->waitForNonStaleResults()
            ->groupBy($field . "[]")
            ->selectKey($field . "[]", "tag")
            ->selectCount()
            ->orderBy("count")
            ->ofType(GroupResult::class)
            ->toList();
    }
}
