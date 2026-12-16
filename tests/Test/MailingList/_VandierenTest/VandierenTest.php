<?php

namespace tests\RavenDB\Test\MailingList\_VandierenTest;

use tests\RavenDB\RemoteTestBase;

class VandierenTest extends RemoteTestBase
{
    public function testWillNotGetInvalidCastException(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new DemoIndex())->execute($store);

            $session = $store->openSession();
            try {
                $demo = new DemoObject();
                $demo->setId("TEST 1");
                $demo->setHash("HASH 1");
                $demo->setName("1");
                $session->store($demo);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $indexResults = $session->query(DemoIndexResult::class, DemoIndex::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("hash", "HASH 1")
                    ->take(10)
                    ->ofType(DemoObject::class)
                    ->toList();

                $containers = array_map(function (DemoObject $x) {
                    $container = new DemoContainer();
                    $container->setId($x->getId());
                    return $container;
                }, $indexResults);

                $ids = array_map(fn(DemoContainer $x) => $x->getId(), $containers);
                $loadResults = $session->load(DemoObject::class, $ids);

                $this->assertCount(1, $loadResults);
                $this->assertEquals("1", $loadResults["TEST 1"]->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
