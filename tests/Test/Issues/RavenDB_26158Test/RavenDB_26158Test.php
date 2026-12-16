<?php

namespace tests\RavenDB\Test\Issues\RavenDB_26158Test;

use RavenDB\Documents\Commands\QueryCommand;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Queries\IndexQuery;
use RavenDB\Documents\Session\BeforeQueryEventArgs;
use RavenDB\Documents\Session\InMemoryDocumentSessionOperations;
use RavenDB\Documents\Session\Operations\Lazy\LazyAggregationQueryOperation;
use RavenDB\Documents\Session\Operations\Lazy\LazyQueryOperation;
use RavenDB\Documents\Session\Operations\Lazy\LazySuggestionQueryOperation;
use RavenDB\Http\ServerNode;
use RavenDB\Primitives\ClosureArray;
use tests\RavenDB\RemoteTestBase;

class RavenDB_26158Test extends RemoteTestBase
{
    public function testCanAddQueryTagToQueriesUrl(): void
    {
        $store = $this->getStoreWithOrder();
        try {
            $session = $store->openSession();
            try {
                $customizedIndexQuery = null;
                $session->advanced()->addBeforeQueryListener(function ($sender, BeforeQueryEventArgs $event) {
                    $event->getQueryCustomization()->withTag("customization-tag");
                });
                $orders = $session->query(Order::class)
                    ->addBeforeQueryExecutedListener(function (IndexQuery $indexQuery) use (&$customizedIndexQuery) {
                        $customizedIndexQuery = $indexQuery;
                    })
                    ->toList();

                $this->assertCount(1, $orders);
                $this->assertEquals("customization-tag", $customizedIndexQuery->getTag());

                $documentIndexQuery = $session->advanced()->documentQuery(Order::class)
                    ->withTag("document-query-tag")
                    ->getIndexQuery();
                $rawIndexQuery = $session->advanced()->rawQuery(Order::class, "from Orders")
                    ->withTag("raw-query-tag")
                    ->getIndexQuery();

                $this->assertEquals("document-query-tag", $documentIndexQuery->getTag());
                $this->assertEquals("raw-query-tag", $rawIndexQuery->getTag());

                $this->assertStringContainsString("tag=customization-tag", $this->queryUrl($store, $session, $customizedIndexQuery));
                $this->assertStringContainsString("tag=document-query-tag", $this->queryUrl($store, $session, $documentIndexQuery));
                $this->assertStringContainsString("tag=raw-query-tag", $this->queryUrl($store, $session, $rawIndexQuery));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanUrlEncodeQueryTag(): void
    {
        $store = $this->getStoreWithOrder();
        try {
            $session = $store->openSession();
            try {
                $query = $session->advanced()->documentQuery(Order::class)->withTag("tag with space");

                $this->assertCount(1, $query->toList());

                $indexQuery = $query->getIndexQuery();
                $this->assertEquals("tag with space", $indexQuery->getTag());
                $this->assertStringContainsString("tag=tag%20with%20space", $this->queryUrl($store, $session, $indexQuery));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanAddQueryTagToLazyQueries(): void
    {
        $store = $this->getStoreWithOrder();
        try {
            $session = $store->openSession();
            try {
                $lazyDocumentQuery = $session->advanced()->documentQuery(Order::class)->withTag("lazy-query-tag");
                $lazyQueryRequest = (new LazyQueryOperation(Order::class, $session, $lazyDocumentQuery->initializeQueryOperation(), new ClosureArray()))
                    ->createRequest();

                $this->assertStringContainsString("tag=lazy-query-tag", $lazyQueryRequest->getQuery());

                $suggestionIndexQuery = new IndexQuery("from Orders");
                $suggestionIndexQuery->setTag("lazy-suggestion-tag");
                $lazySuggestionRequest = (new LazySuggestionQueryOperation($session, $suggestionIndexQuery, function () {}, function () {}))
                    ->createRequest();

                $this->assertStringContainsString("tag=lazy-suggestion-tag", $lazySuggestionRequest->getQuery());

                $aggregationIndexQuery = new IndexQuery("from Orders");
                $aggregationIndexQuery->setTag("lazy-aggregation-tag");
                $lazyAggregationRequest = (new LazyAggregationQueryOperation($session, $aggregationIndexQuery, function () {}, function () {}))
                    ->createRequest();

                $this->assertStringContainsString("tag=lazy-aggregation-tag", $lazyAggregationRequest->getQuery());

                $lazyOrders = $session->advanced()->documentQuery(Order::class)->withTag("lazy-query-tag")->lazily();
                $this->assertCount(1, $lazyOrders->getValue());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function queryUrl(DocumentStoreInterface $store, InMemoryDocumentSessionOperations $session, IndexQuery $indexQuery): string
    {
        $node = new ServerNode();
        $node->setUrl($store->getUrls()[0]);
        $node->setDatabase($store->getDatabase());

        return (new QueryCommand($session, $indexQuery, false, false))->createUrl($node);
    }

    private function getStoreWithOrder(): DocumentStoreInterface
    {
        $store = $this->getDocumentStore();

        $session = $store->openSession();
        try {
            $session->store(new Order(), "orders/1");
            $session->saveChanges();
        } finally {
            $session->close();
        }

        return $store;
    }
}
