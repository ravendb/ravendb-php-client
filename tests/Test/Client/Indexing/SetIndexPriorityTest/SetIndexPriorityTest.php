<?php

namespace tests\RavenDB\Test\Client\Indexing\SetIndexPriorityTest;

use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Indexes\IndexPriority;
use RavenDB\Documents\Operations\Indexes\GetIndexOperation;
use RavenDB\Documents\Operations\Indexes\SetIndexesPriorityOperation;
use RavenDB\Documents\Session\QueryStatistics;
use tests\RavenDB\Infrastructure\Entity\Person;
use tests\RavenDB\RemoteTestBase;

class SetIndexPriorityTest extends RemoteTestBase
{
    public function testSetAutoIndexPriority(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $person = new Person();
                $person->setName("Vasia");
                $session->store($person);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $statistics = new QueryStatistics();
            $session = $store->openSession();
            try {
                $session->query(Person::class)
                    ->waitForNonStaleResults()
                    ->statistics($statistics)
                    ->whereEquals("name", "Vasia")
                    ->toList();
            } finally {
                $session->close();
            }

            $indexName = $statistics->getIndexName();

            foreach ([IndexPriority::low(), IndexPriority::high(), IndexPriority::normal()] as $priority) {
                $store->maintenance()->send(new SetIndexesPriorityOperation($indexName, $priority));

                /** @var IndexDefinition $index */
                $index = $store->maintenance()->send(new GetIndexOperation($indexName));
                $this->assertEquals($priority->getValue(), $index->getPriority()->getValue());
            }
        } finally {
            $store->close();
        }
    }
}
