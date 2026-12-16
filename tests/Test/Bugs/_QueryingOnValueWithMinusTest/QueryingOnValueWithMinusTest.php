<?php

namespace tests\RavenDB\Test\Bugs\_QueryingOnValueWithMinusTest;

use tests\RavenDB\RemoteTestBase;

class QueryingOnValueWithMinusTest extends RemoteTestBase
{
    public function testCanQueryOnValuesContainingMinus(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $person = new Person();
                $person->setName("Bruce-Lee");
                $session->store($person);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $list = $session->advanced()->documentQuery(Person::class)
                    ->whereEquals("name", "Bruce-Lee")
                    ->toList();

                $this->assertCount(1, $list);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
