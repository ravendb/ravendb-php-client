<?php

namespace tests\RavenDB\Test\MailingList\_WhereInTest;

use RavenDB\Documents\DocumentStoreInterface;
use tests\RavenDB\RemoteTestBase;

class WhereInTest extends RemoteTestBase
{
    private const NAMES = ["Person One", "PersonTwo"];

    public function testWhereInUsingIndexNotAnalyzed(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new PersonsNotAnalyzed())->execute($store);
            $this->storePeople($store);

            $session = $store->openSession();
            try {
                $results = $session->advanced()->documentQuery(Person::class, PersonsNotAnalyzed::class)
                    ->whereIn("name", self::NAMES, true)
                    ->toList();

                $this->assertCount(2, $results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testWhereInNotUsingIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storePeople($store);

            $session = $store->openSession();
            try {
                $results = $session->advanced()->documentQuery(Person::class)
                    ->waitForNonStaleResults()
                    ->whereIn("name", self::NAMES)
                    ->toList();

                $this->assertCount(2, $results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testWhereInUsingQueryIndexNotAnalyzed(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new PersonsNotAnalyzed())->execute($store);
            $this->storePeople($store);

            $session = $store->openSession();
            try {
                $count = $session->query(Person::class, PersonsNotAnalyzed::class)
                    ->whereIn("name", self::NAMES, true)
                    ->count();

                $this->assertEquals(2, $count);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testWhereInUsingQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storePeople($store);

            $session = $store->openSession();
            try {
                $count = $session->query(Person::class)
                    ->waitForNonStaleResults()
                    ->whereIn("name", self::NAMES)
                    ->count();

                $this->assertEquals(2, $count);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storePeople(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            foreach (self::NAMES as $name) {
                $person = new Person();
                $person->setName($name);
                $session->store($person);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }

        $this->waitForIndexing($store);
    }
}
