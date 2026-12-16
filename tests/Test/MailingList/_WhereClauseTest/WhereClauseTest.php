<?php

namespace tests\RavenDB\Test\MailingList\_WhereClauseTest;

use tests\RavenDB\RemoteTestBase;

class WhereClauseTest extends RemoteTestBase
{
    public function testATest(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $entity = new TestEntity();
                $entity->setIntType(2147483647);
                $session->store($entity);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $entities = $session->query(TestEntity::class)
                    ->waitForNonStaleResults()
                    ->whereGreaterThan("intType", 0)
                    ->toList();

                $this->assertNotEmpty($entities);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
