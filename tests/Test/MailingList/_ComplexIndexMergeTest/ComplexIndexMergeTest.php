<?php

namespace tests\RavenDB\Test\MailingList\_ComplexIndexMergeTest;

use tests\RavenDB\RemoteTestBase;

class ComplexIndexMergeTest extends RemoteTestBase
{
    public function testCanQueryOnBothProperties(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $entity = new Entity();
                $entity->setEntityARef(new Ref());
                $entity->setEntityBRef(new Ref());
                $session->store($entity);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $id = "00000000-0000-0000-0000-000000000000";

                foreach (["entityARef.id", "entityBRef.id", "entityARef.id"] as $field) {
                    $this->assertNotEmpty(
                        $session->query(Entity::class)
                            ->waitForNonStaleResults()
                            ->whereEquals($field, $id)
                            ->toList()
                    );
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
