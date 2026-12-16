<?php

namespace tests\RavenDB\Test\Bugs\_QueryingByNegativeTest;

use RavenDB\Documents\Indexes\FieldIndexing;
use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Indexes\IndexFieldOptions;
use RavenDB\Documents\Operations\Indexes\PutIndexesOperation;
use RavenDB\Documents\Queries\Query;
use tests\RavenDB\RemoteTestBase;

class QueryingByNegativeTest extends RemoteTestBase
{
    public function testCanQueryByNullUsingLinq(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $person = new Person();
                $person->setAge(-5);
                $session->store($person);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $ageOptions = new IndexFieldOptions();
            $ageOptions->setIndexing(FieldIndexing::exact());

            $indexDefinition = new IndexDefinition();
            $indexDefinition->setName("People/ByAge");
            $indexDefinition->setMaps(["from doc in docs.People select new { doc.age }"]);
            $indexDefinition->setFields(["age" => $ageOptions]);
            $store->maintenance()->send(new PutIndexesOperation($indexDefinition));

            $session = $store->openSession();
            try {
                $count = $session->query(Person::class, Query::index("People/ByAge"))
                    ->waitForNonStaleResults()
                    ->whereEquals("age", -5)
                    ->count();

                $this->assertEquals(1, $count);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
