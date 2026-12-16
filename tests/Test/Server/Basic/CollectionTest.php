<?php

namespace tests\RavenDB\Test\Server\Basic;

use RavenDB\Documents\Operations\DatabaseStatistics;
use RavenDB\Documents\Operations\DeleteByQueryOperation;
use RavenDB\Documents\Operations\GetStatisticsOperation;
use RavenDB\Documents\Queries\IndexQuery;
use RavenDB\Type\Duration;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class CollectionTest extends RemoteTestBase
{
    public function testCanDeleteCollection(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                for ($i = 1; $i <= 10; $i++) {
                    $user = new User();
                    $user->setName("User " . $i);
                    $session->store($user, "users/" . $i);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $operation = $store->operations()->sendAsync(new DeleteByQueryOperation(new IndexQuery("FROM Users")));
            $operation->waitForCompletion(Duration::ofMinutes(5));

            /** @var DatabaseStatistics $stats */
            $stats = $store->maintenance()->send(new GetStatisticsOperation());

            $this->assertEquals(0, $stats->getCountOfDocuments());
        } finally {
            $store->close();
        }
    }
}
