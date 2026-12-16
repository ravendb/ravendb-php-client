<?php

namespace tests\RavenDB\Test\Issues\RavenDB_7315Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_7315Test extends RemoteTestBase
{
    public function testShouldAtBeEscaped(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new Index())->execute($store);

            $session = $store->openSession();
            try {
                $entity = new MyEntity();
                $entity->setAuthorId("users/42");
                $entity->setTitle("@andrew is a fine guy");
                $entity->setLanguage("en");
                $session->store($entity);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $results = $session->query(MyEntity::class, Index::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("authorId", "users/42")
                    ->andAlso()
                    ->whereStartsWith("title", "@")
                    ->andAlso()
                    ->whereIn("language", ["en", "pt"])
                    ->toList();

                $this->assertContains("@andrew is a fine guy", array_map(fn(MyEntity $e) => $e->getTitle(), $results));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
