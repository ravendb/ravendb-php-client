<?php

namespace tests\RavenDB\Test\Issues\RavenDB_13975Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_13975Test extends RemoteTestBase
{
    public function testCanGetDocumentsWithEscapeCharacters(): void
    {
        $store = $this->getDocumentStore();
        try {
            $chars = str_repeat(" \0", 512);

            $session = $store->openSession();
            try {
                for ($i = 0; $i < 30; $i++) {
                    $entity = new Entity();
                    $entity->setChars($chars);
                    $session->store($entity);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $entities = $session->query(Entity::class)->toList();
                $this->assertCount(30, $entities);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
