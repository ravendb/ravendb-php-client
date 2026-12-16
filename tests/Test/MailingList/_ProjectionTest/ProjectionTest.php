<?php

namespace tests\RavenDB\Test\MailingList\_ProjectionTest;

use RavenDB\Documents\Queries\QueryData;
use RavenDB\Documents\Session\DocumentSessionInterface;
use tests\RavenDB\RemoteTestBase;

class ProjectionTest extends RemoteTestBase
{
    public function testActuallyGetData(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $this->createData($session);

                $foos = $session->query(Foo::class)
                    ->waitForNonStaleResults()
                    ->whereGreaterThan("data", 1)
                    ->selectFields(FooWithId::class, new QueryData(["id", "data"], ["id", "data"]))
                    ->toList();

                $this->assertCount(3, $foos);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testShouldBeAbleToProjectIdOntoAnotherFieldCalledId(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $this->createData($session);

                /** @var FooWithId[] $foos */
                $foos = $session->query(Foo::class)
                    ->waitForNonStaleResults()
                    ->whereGreaterThan("data", 1)
                    ->selectFields(FooWithId::class, new QueryData(["id", "data"], ["id", "data"]))
                    ->toList();

                $this->assertNotNull($foos[0]->getId());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testShouldBeAbleToProjectIdOntoAnotherName(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $this->createData($session);

                /** @var FooWithFooId[] $foos */
                $foos = $session->query(Foo::class)
                    ->waitForNonStaleResults()
                    ->whereGreaterThan("data", 1)
                    ->selectFields(FooWithFooId::class, new QueryData(["id()", "data"], ["fooId", "data"]))
                    ->toList();

                $this->assertNotNull($foos[0]->getFooId());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testShouldBeAbleToProjectIdOntoAnotherNameButIdFieldWillBeFilledAnyway(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $this->createData($session);

                /** @var FooWithFooIdAndId[] $foos */
                $foos = $session->query(Foo::class)
                    ->waitForNonStaleResults()
                    ->whereGreaterThan("data", 1)
                    ->selectFields(FooWithFooIdAndId::class, new QueryData(["id", "data"], ["fooId", "data2"]))
                    ->toList();

                $this->assertNotNull($foos[0]->getId());
                $this->assertNotNull($foos[0]->getFooId());
                $this->assertEquals($foos[0]->getId(), $foos[0]->getFooId());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function createData(DocumentSessionInterface $session): void
    {
        foreach ([1, 2, 3, 4] as $data) {
            $foo = new Foo();
            $foo->setData($data);
            $session->store($foo);
        }
        $session->saveChanges();
    }
}
