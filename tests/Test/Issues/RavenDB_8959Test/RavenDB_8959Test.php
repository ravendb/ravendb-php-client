<?php

namespace tests\RavenDB\Test\Issues\RavenDB_8959Test;

use RavenDB\Documents\DocumentStore;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_8959Test extends RemoteTestBase
{
    protected function customizeStore(DocumentStore &$store): void
    {
        $generator = new SingleNodeMultiDatabaseHiLoIdGenerator($store);
        $store->getConventions()->setDocumentIdGenerator(
            fn(?string $database, object $entity) => $generator->generateDocumentId($database, $entity)
        );
    }

    public function testCanCustomizeHiloGeneration(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $entity = new User();
                $session->store($entity);
                $this->assertEquals("users/1", $entity->getId());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
