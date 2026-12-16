<?php

namespace tests\RavenDB\Test\Issues\RavenDB_6345Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_6345Test extends RemoteTestBase
{
    public function testNotOperatorShouldBeInvokedOnTheProperAstNode(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new SomeClassIndex())->execute($store);

            $session = $store->openSession();
            try {
                $entity = new SomeClass();
                $entity->setCulture("EU");
                $entity->setCatalogId("Catalog/Test");
                $entity->setModelId(4);
                $session->store($entity);
                $session->saveChanges();

                $this->waitForIndexing($store);

                $results = $session->query(SomeClass::class, "SomeClassIndex")
                    ->openSubclause()
                        ->whereEquals("culture", "EU")
                        ->andAlso()
                        ->not()
                        ->whereEquals("modelId", 5)
                    ->closeSubclause()
                    ->orElse()
                    ->whereEquals("catalogId", "Catalog/Test")
                    ->toList();

                $this->assertCount(1, $results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
