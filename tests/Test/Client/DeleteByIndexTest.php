<?php

namespace tests\RavenDB\Test\Client;

use RavenDB\Documents\Operations\DatabaseStatistics;
use RavenDB\Documents\Operations\DeleteByQueryOperation;
use RavenDB\Documents\Operations\GetStatisticsOperation;
use RavenDB\Documents\Queries\IndexQuery;
use RavenDB\Documents\Queries\QueryOperationOptions;
use RavenDB\Documents\Session\QueryStatistics;
use RavenDB\Type\Duration;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class DeleteByIndexTest extends RemoteTestBase
{
    public function testDeleteByIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user1 = new User();
                $user1->setName("Fitzchak");
                $session->store($user1);

                $user2 = new User();
                $user2->setName("Arek");
                $session->store($user2);

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $session->query(User::class)
                    ->waitForNonStaleResults()
                    ->statistics($stats)
                    ->whereEquals("name", "Arek")
                    ->toList();

                $indexName = $stats->getIndexName();
            } finally {
                $session->close();
            }

            $options = new QueryOperationOptions();
            $options->setAllowStale(false);
            $operation = $store->operations()->sendAsync(
                new DeleteByQueryOperation(new IndexQuery("FROM INDEX '" . $indexName . "'"), $options)
            );
            $operation->waitForCompletion(Duration::ofSeconds(60));

            /** @var DatabaseStatistics $stats */
            $stats = $store->maintenance()->send(new GetStatisticsOperation());

            $this->assertEquals(1, $stats->getCountOfDocuments());
        } finally {
            $store->close();
        }
    }
}
