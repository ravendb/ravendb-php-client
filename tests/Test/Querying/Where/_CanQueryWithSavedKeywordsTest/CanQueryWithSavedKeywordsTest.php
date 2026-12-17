<?php

namespace tests\RavenDB\Test\Querying\Where\_CanQueryWithSavedKeywordsTest;

use tests\RavenDB\RemoteTestBase;

class CanQueryWithSavedKeywordsTest extends RemoteTestBase
{
    private function assertCanQueryFor(string $keyword): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new TestDoc($keyword));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $doc = $session->query(TestDoc::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("someProperty", $keyword)
                    ->firstOrDefault();

                $this->assertNotNull($doc);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanQueryWithNot(): void
    {
        $this->assertCanQueryFor("NOT");
    }

    public function testCanQueryWithOr(): void
    {
        $this->assertCanQueryFor("OR");
    }

    public function testCanQueryWithAnd(): void
    {
        $this->assertCanQueryFor("AND");
    }
}
