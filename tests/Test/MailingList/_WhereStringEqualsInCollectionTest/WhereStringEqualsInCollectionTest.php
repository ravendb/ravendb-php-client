<?php

namespace tests\RavenDB\Test\MailingList\_WhereStringEqualsInCollectionTest;

use tests\RavenDB\RemoteTestBase;

class WhereStringEqualsInCollectionTest extends RemoteTestBase
{
    public function testAnyInCollectionEqualsConstantShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $data = [
                    "Entity with collection" => ["CollectionItem1", "CollectionItem2"],
                    "entity with collection" => ["collectionitem1", "collectionitem2"],
                ];
                foreach ($data as $stringData => $collection) {
                    $entity = new MyEntity();
                    $entity->setStringData($stringData);
                    $entity->setStringCollection($collection);
                    $session->store($entity);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $count = $session->query(MyEntity::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("stringCollection", "CollectionItem1")
                    ->count();

                $this->assertEquals(2, $count);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
