<?php

namespace tests\RavenDB\Test\Issues\RavenDB_26250Test;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Session\QueryStatistics;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_26250Test extends RemoteTestBase
{
    public function testStatistics_ShouldBePopulated_WhenCalledAfterToDocumentQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store);

            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $results = $session->query(User::class)
                    ->whereEquals("name", "Anne")
                    ->waitForNonStaleResults()
                    ->statistics($stats)
                    ->toList();

                $this->assertNotNull($stats->getIndexName());
                $this->assertCount(1, $results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testStatistics_ShouldBePopulated_WhenCalledOnBothSidesOfToDocumentQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store);

            $session = $store->openSession();
            try {
                $stats5 = new QueryStatistics();
                $stats6 = new QueryStatistics();
                $results = $session->query(User::class)
                    ->statistics($stats5)
                    ->waitForNonStaleResults()
                    ->whereEquals("name", "Anne")
                    ->orElse()
                    ->whereEquals("name", "Robert")
                    ->statistics($stats6)
                    ->toList();

                $this->assertNotNull($stats5->getIndexName());
                $this->assertNotNull($stats6->getIndexName());
                $this->assertCount(2, $results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storeUsers(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            foreach (["Anne", "Robert"] as $name) {
                $user = new User();
                $user->setName($name);
                $session->store($user);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
