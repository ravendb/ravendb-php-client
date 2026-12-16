<?php

namespace tests\RavenDB\Test\Issues\RavenDB_16439Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_16439Test extends RemoteTestBase
{
    public function testCanSuggest(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(DocumentationPage::create("Hamlet", "aaa"));
                $session->store(DocumentationPage::create("Makbet", "bbb"));
                $session->saveChanges();

                $results = $session->advanced()->documentQuery(DocumentationPage::class)
                    ->waitForNonStaleResults()
                    ->search("title", "\"")->boost(50)
                    ->orElse()
                    ->search("textContent", "\"aaa")->boost(35)
                    ->toList();

                $this->assertCount(1, $results);
                $this->assertEquals("Hamlet", $results[0]->getTitle());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
