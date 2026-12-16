<?php

namespace tests\RavenDB\Test\Issues\RavenDB_21484Test;

use RavenDB\Documents\Queries\Highlighting\HighlightingOptions;
use RavenDB\Documents\Queries\Highlighting\Highlightings;
use tests\RavenDB\RemoteTestBase;

class RavenDB_21484Test extends RemoteTestBase
{
    public function testSearchWithHighlightsThatAreNotIncluded(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $eventsItem = new EventsItem();
                $eventsItem->setSlug("ravendb-indexes-explained");
                $eventsItem->setTitle("RavenDB indexes explained");
                $eventsItem->setContent("Itamar Syn-Hershko: Afraid of Map/Reduce? In this session, core RavenDB developer Itamar Syn-Hershko will walk through the RavenDB indexing process, grok it and much more.");
                $session->store($eventsItem);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            (new ContentSearchIndex())->execute($store);

            $session = $store->openSession();
            try {
                $options = new HighlightingOptions();
                $options->setPreTags(["<span style='background: yellow'>"]);
                $options->setPostTags(["</span>"]);

                $contentHighlighting = new Highlightings();

                $results = $session->advanced()->documentQuery(EventsItem::class, ContentSearchIndex::class)
                    ->waitForNonStaleResults()
                    ->highlight("content", 128, 2, $options, $contentHighlighting)
                    ->search("content", "session")->boost(15)
                    ->selectFields(EventsItem::class, "id()")
                    ->toList();

                $this->assertCount(1, $results);
                $this->assertCount(1, $contentHighlighting->getResultIndents());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
