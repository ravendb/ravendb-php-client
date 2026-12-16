<?php

namespace tests\RavenDB\Test\Issues\RavenDB_20673Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_20673Test extends RemoteTestBase
{
    public function testCustomizeDisplayNameWithSpaces(): void
    {
        $this->assertSuggestionsUnderDisplayName("Customized name with spaces");
    }

    public function testCustomizeDisplayNameWithOutSpaces(): void
    {
        $this->assertSuggestionsUnderDisplayName("CustomizedName");
    }

    private function assertSuggestionsUnderDisplayName(string $displayName): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(User::create("dan"));
                $session->store(User::create("daniel"));
                $session->store(User::create("danielle"));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $suggestionQuery = $session->query(User::class)
                    ->suggestUsing(function($builder) use ($displayName) {
                        return $builder->byField("name", "daniele")->withDisplayName($displayName);
                    });

                $this->assertStringContainsString($displayName, $suggestionQuery->toString());

                $results = $suggestionQuery->execute();
                $this->assertCount(2, $results[$displayName]->getSuggestions());
                $this->assertEquals("danielle", $results[$displayName]->getSuggestions()[0]);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
