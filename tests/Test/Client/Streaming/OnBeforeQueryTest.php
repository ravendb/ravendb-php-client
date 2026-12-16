<?php

namespace tests\RavenDB\Test\Client\Streaming;

use RavenDB\Documents\Session\BeforeQueryEventArgs;
use tests\RavenDB\RemoteTestBase;
use tests\RavenDB\Test\Client\Streaming\_OnBeforeQueryTest\Article;

class OnBeforeQueryTest extends RemoteTestBase
{
    public function testShouldStreamArticlesOfTenant1(): void
    {
        $tenantA = 'tenantA';
        $tenantB = 'tenantB';

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(Article::create($tenantA, 'Article1', false));
                $session->store(Article::create($tenantA, 'Article2', false));
                $session->store(Article::create($tenantA, 'Article Deleted', true));

                $session->store(Article::create($tenantB, 'Article3', false));
                $session->store(Article::create($tenantB, 'Article4', false));
                $session->store(Article::create($tenantB, 'Article5 Deleted', true));

                $session->saveChanges();

                $session->advanced()->addBeforeQueryListener(function ($sender, BeforeQueryEventArgs $event) use ($tenantA) {
                    $queryToBeExecuted = $event->getQueryCustomization()->getQuery();
                    $queryToBeExecuted->intersect();
                    $queryToBeExecuted->whereEquals('tenantId', $tenantA);
                });

                $queryResult = $session->query(Article::class)->whereEquals('deleted', false)->toList();
                $this->assertCount(2, $queryResult);
                foreach ($queryResult as $article) {
                    $this->assertEquals($tenantA, $article->tenantId);
                }

                $streamedItems = [];
                $query = $session->query(Article::class)->whereEquals('deleted', false);
                foreach ($session->advanced()->stream($query) as $result) {
                    $streamedItems[] = $result->getDocument();
                }

                $this->assertCount(2, $streamedItems);
                foreach ($streamedItems as $article) {
                    $this->assertEquals($tenantA, $article->tenantId);
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
