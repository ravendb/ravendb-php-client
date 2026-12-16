<?php

namespace tests\RavenDB\Test\Issues\_RavenDB_10837Test;

use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Operations\Indexes\PutIndexesOperation;
use RavenDB\Documents\Session\QueryStatistics;
use tests\RavenDB\RemoteTestBase;

class RavenDB_10837Test extends RemoteTestBase
{
    public function testCanWaitForIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            $entityByName = new IndexDefinition();
            $entityByName->setName("EntityByName");
            $entityByName->setMaps(["from doc in docs \r\nselect new \r\n{ \r\n    " .
                "Tag = doc[\"@metadata\"][\"Raven-Entity-Name\"], \r\n    " .
                "LastModified = (DateTime)doc[\"@metadata\"][\"Last-Modified\"],\r\n    " .
                "LastModifiedTicks = ((DateTime)doc[\"@metadata\"][\"Last-Modified\"]).Ticks \r\n}"]);

            $store->maintenance()->send(new PutIndexesOperation($entityByName));

            $session = $store->openSession();
            try {
                $entity = new Entity();
                $entity->setId("Entity/1");
                $session->store($entity);
                $session->advanced()->waitForIndexesAfterSaveChanges();
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $statistics = new QueryStatistics();
                $entities = $session->query(Entity::class)->statistics($statistics)->toList();
                $this->assertNotEmpty($entities);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
