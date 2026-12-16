<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3987Test;

use RavenDB\Documents\Operations\DeleteByQueryOperation;
use RavenDB\Documents\Queries\IndexQuery;
use RavenDB\Parameters;
use tests\RavenDB\RemoteTestBase;

class RavenDB_3987Test extends RemoteTestBase
{
    public function testDeleteByQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $persons = [["Bob", 40], ["Bob", 25], ["Bob", 42], ["Bob", 40], ["Bobina", 30], ["Bob", 43], ["Adi", 40], ["Adina", 20]];
                foreach ($persons as [$name, $age]) {
                    $session->store(new Person($name, $age));
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            (new Person_ByName())->execute($store);
            (new Person_ByAge())->execute($store);

            $this->waitForIndexing($store);

            $byName = new IndexQuery("from index 'Person/ByName' where name = \$name");
            $byName->setQueryParameters(Parameters::fromArray(["name" => "Bob"]));
            $operation1 = $store->operations()->sendAsync(new DeleteByQueryOperation($byName));
            $operation1->waitForCompletion(15);

            $this->waitForIndexing($store);

            $byAge = new IndexQuery("from index 'Person/ByAge' where age < \$age");
            $byAge->setQueryParameters(Parameters::fromArray(["age" => 35]));
            $operation2 = $store->operations()->sendAsync(new DeleteByQueryOperation($byAge));
            $operation2->waitForCompletion(15);

            $session = $store->openSession();
            try {
                $persons = $session->query(Person::class)->toList();

                $this->assertCount(1, $persons);
                $this->assertEquals("Adi", $persons[0]->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
