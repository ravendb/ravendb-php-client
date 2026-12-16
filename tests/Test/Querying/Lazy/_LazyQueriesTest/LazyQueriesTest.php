<?php

namespace tests\RavenDB\Test\Querying\Lazy\_LazyQueriesTest;

use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Indexes\IndexFieldOptions;
use RavenDB\Documents\Operations\Indexes\PutIndexesOperation;
use RavenDB\Documents\Queries\Query;
use tests\RavenDB\RemoteTestBase;

class LazyQueriesTest extends RemoteTestBase
{
    public function testLazyRawQueryWithParametersAndProjectionFunction(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach ([1, 2] as $position) {
                    $item = new Item();
                    $item->setPosition((float) $position);
                    $session->store($item, "items/" . $position);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $lazyItems = $session->advanced()->rawQuery(Item::class, "
declare function triple(pos) { return pos * 3; }
from Items
where id() in (\$ids)
select triple(position) as position
")
                    ->addParameter("ids", ["items/1", "items/2"])
                    ->lazily();

                $this->assertEquals(0, $session->advanced()->getNumberOfRequests());

                $items = $lazyItems->getValue();

                $this->assertEquals(1 * 3, $items[0]->getPosition());
                $this->assertEquals(2 * 3, $items[1]->getPosition());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testQueryWithProjectionAfterWaitingForNonStaleResults(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (["oren", "ayende"] as $name) {
                    $user = new User();
                    $user->setName($name);
                    $session->store($user);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->query(User::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("name", "oren")
                    ->toList();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $result = $session->query(User::class)
                    ->whereEquals("name", "oren")
                    ->selectFields(UserName::class)
                    ->toList();

                $this->assertEquals("oren", $result[0]->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testLazySuggestions(): void
    {
        $store = $this->getDocumentStore();
        try {
            $fieldOptions = new IndexFieldOptions();
            $fieldOptions->setSuggestions(true);

            $indexDefinition = new IndexDefinition();
            $indexDefinition->setName("Test");
            $indexDefinition->setMaps(["from doc in docs.Users select new { doc.name }"]);
            $indexDefinition->setFields(["name" => $fieldOptions]);

            $store->maintenance()->send(new PutIndexesOperation($indexDefinition));

            $session = $store->openSession();
            try {
                foreach (["Ayende", "Oren"] as $name) {
                    $user = new User();
                    $user->setName($name);
                    $session->store($user);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $oldRequests = $session->advanced()->getNumberOfRequests();

                $suggestionQueryResult = $session->query(User::class, Query::index("test"))
                    ->suggestUsing(fn($x) => $x->byField("name", "Owen"))
                    ->executeLazy();

                $this->assertEquals($oldRequests, $session->advanced()->getNumberOfRequests());
                $this->assertCount(1, $suggestionQueryResult->getValue()["name"]->getSuggestions());
                $this->assertEquals("oren", $suggestionQueryResult->getValue()["name"]->getSuggestions()[0]);
                $this->assertEquals($oldRequests + 1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
