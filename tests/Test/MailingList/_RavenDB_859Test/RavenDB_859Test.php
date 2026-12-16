<?php

namespace tests\RavenDB\Test\MailingList\_RavenDB_859Test;

use RavenDB\Documents\DocumentStoreInterface;
use tests\RavenDB\RemoteTestBase;

class RavenDB_859Test extends RemoteTestBase
{
    public function testNestedType(): void
    {
        $store = $this->getDocumentStore();
        try {
            $barId = $this->createData($store);

            $session = $store->openSession();
            try {
                /** @var TestIndexResult[] $results */
                $results = $session->query(TestIndexResult::class, TestIndex::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("id", $barId)
                    ->toList();

                $this->assertCount(1, $results);
                $this->assertEquals($barId, $results[0]->getId());
                $this->assertEquals(4, $results[0]->getCount());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testOuterType(): void
    {
        $store = $this->getDocumentStore();
        try {
            $barId = $this->createData($store);

            $session = $store->openSession();
            try {
                /** @var OuterResult[] $results */
                $results = $session->query(OuterResult::class, TestIndex::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("id", $barId)
                    ->toList();

                $this->assertCount(1, $results);
                $this->assertEquals($barId, $results[0]->getId());
                $this->assertEquals(4, $results[0]->getCount());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function createData(DocumentStoreInterface $store): string
    {
        (new TestIndex())->execute($store);

        $session = $store->openSession();
        try {
            $bars = [];
            foreach (["A", "B", "C"] as $name) {
                $bar = new Bar();
                $bar->setName($name);
                $session->store($bar);
                $bars[] = $bar;
            }

            for ($i = 0; $i < 4; $i++) {
                $foo = new Foo();
                $foo->setBars($bars);
                $session->store($foo);
            }
            $session->saveChanges();

            return $bars[0]->getId();
        } finally {
            $session->close();
        }
    }
}
