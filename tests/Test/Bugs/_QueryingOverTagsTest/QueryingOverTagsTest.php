<?php

namespace tests\RavenDB\Test\Bugs\_QueryingOverTagsTest;

use tests\RavenDB\RemoteTestBase;

class QueryingOverTagsTest extends RemoteTestBase
{
    public function testCanChainWheresWhenQueryingCollectionWithAny(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $entity = new EntityWithTags();
                $entity->setTags(["FOO", "BAR"]);
                $session->store($entity);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $query = $session->query(EntityWithTags::class)
                    ->waitForNonStaleResults();

                foreach (["FOO", "BAR"] as $tag) {
                    $query = $query->whereEquals("tags", $tag);
                }

                $this->assertNotEmpty($query->toList());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
