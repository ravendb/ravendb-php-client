<?php

namespace tests\RavenDB\Test\MailingList\_LazyEncodingTest;

use RavenDB\Documents\Queries\Facets\AggregationDocumentQueryInterface;
use RavenDB\Documents\Queries\Facets\Facet;
use RavenDB\Documents\Session\DocumentSessionInterface;
use tests\RavenDB\RemoteTestBase;

class LazyEncodingTest extends RemoteTestBase
{
    public function testShouldNotMatterForFacets(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new UserIndex())->execute($store);

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Oren");
                $user->setAdmin(true);
                $session->store($user);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $result = self::adminFacetQuery($session)->execute();
                $this->assertCount(0, $result["admin"]->getValues());
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $result = self::adminFacetQuery($session)->executeLazy()->getValue();
                $this->assertCount(0, $result["admin"]->getValues());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function adminFacetQuery(DocumentSessionInterface $session): AggregationDocumentQueryInterface
    {
        return $session->advanced()->documentQuery(User::class, UserIndex::class)
            ->whereLucene("name", "Oren")
            ->andAlso()
            ->whereLucene("name", "Eini")
            ->aggregateBy([new Facet("admin")]);
    }
}
