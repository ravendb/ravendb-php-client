<?php

namespace tests\RavenDB\Test\Issues\RavenDB_1443Test;

use RavenDB\Documents\Queries\MoreLikeThis\MoreLikeThisOptions;
use tests\RavenDB\RemoteTestBase;

class RavenDB_1443Test extends RemoteTestBase
{
    public function testCanUseMoreLikeThisLazy(): void
    {
        $store = $this->getDocumentStore();
        try {
            $lorem = [
                "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam semper, leo sit amet auctor aliquam, erat ligula dictum eros",
                " Aliquam eleifend, dui vitae fermentum bibendum, nunc sem tempus risus, posuere interdum arcu diam sit amet sem",
                " Suspendisse a nunc rutrum, rutrum arcu ut, tempor est."
            ];

            $store->executeIndex(new ArticleIndex());

            $session = $store->openSession();
            try {
                for ($i = 0; $i < 10; $i++) {
                    $article = new Article();
                    $article->setName("Art/" . $i);
                    $article->setArticleBody($lorem[$i % 3]);
                    $session->store($article, "articles/" . $i);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $oldRequests = $session->advanced()->getNumberOfRequests();

                $options = new MoreLikeThisOptions();
                $options->setMinimumTermFrequency(0);
                $options->setMinimumDocumentFrequency(0);

                $moreLikeThisLazy = $session->query(Article::class, ArticleIndex::class)
                    ->moreLikeThis(function($f) use ($options) {
                        return $f->usingDocument(function($b) { return $b->whereEquals("id()", "articles/0"); })->withOptions($options);
                    })
                    ->lazily();

                $this->assertEquals($oldRequests, $session->advanced()->getNumberOfRequests());
                $this->assertNotEmpty($moreLikeThisLazy->getValue());
                $this->assertEquals($oldRequests + 1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
