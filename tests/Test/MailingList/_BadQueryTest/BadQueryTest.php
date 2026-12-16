<?php

namespace tests\RavenDB\Test\MailingList\_BadQueryTest;

use RavenDB\Documents\Session\QueryStatistics;
use tests\RavenDB\RemoteTestBase;

class BadQueryTest extends RemoteTestBase
{
    public function testShouldNotNull(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $entity = new Entity();
                $entity->setNumber("0373100117415000026");
                $session->store($entity);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $res = $session->query(Entity::class)->waitForNonStaleResults()->count();
                $this->assertEquals(1, $res);
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $item = $session->query(Entity::class)
                    ->waitForNonStaleResults()
                    ->statistics($stats)
                    ->whereEquals("number", "0373100117415000026")
                    ->firstOrDefault();

                $this->assertNotNull($item);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
