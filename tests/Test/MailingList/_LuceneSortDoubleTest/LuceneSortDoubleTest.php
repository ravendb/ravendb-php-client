<?php

namespace tests\RavenDB\Test\MailingList\_LuceneSortDoubleTest;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Session\OrderingType;
use tests\RavenDB\RemoteTestBase;

class LuceneSortDoubleTest extends RemoteTestBase
{
    public function testNormalQuerySortingByDoubleShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeDocs($store);

            $session = $store->openSession();
            try {
                $results = $session->query(ClassWithDouble::class, ClassWithDouble_Index::class)
                    ->waitForNonStaleResults()
                    ->orderBy("rating", OrderingType::double())
                    ->toList();

                $this->assertEquals([1, 4, 5, 6, 7], self::ratings($results));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testLuceneQuerySortingByDoubleDescShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeDocs($store);

            $session = $store->openSession();
            try {
                $results = $session->advanced()->documentQuery(ClassWithDouble::class, ClassWithDouble_Index::class)
                    ->waitForNonStaleResults()
                    ->orderByDescending("rating", OrderingType::double())
                    ->toList();

                $this->assertEquals([7, 6, 5, 4, 1], self::ratings($results));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testLuceneQuerySortingByDoubleShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeDocs($store);

            $session = $store->openSession();
            try {
                $results = $session->advanced()->documentQuery(ClassWithDouble::class, ClassWithDouble_Index::class)
                    ->waitForNonStaleResults()
                    ->orderBy("rating", OrderingType::double())
                    ->toList();

                $this->assertEquals([1, 4, 5, 6, 7], self::ratings($results));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function ratings(array $results): array
    {
        return array_map(fn(ClassWithDouble $x) => $x->getRating(), $results);
    }

    private function storeDocs(DocumentStoreInterface $store): void
    {
        (new ClassWithDouble_Index())->execute($store);

        $session = $store->openSession();
        try {
            foreach ([5, 1, 6, 4, 7] as $rating) {
                $doc = new ClassWithDouble();
                $doc->setRating($rating);
                $session->store($doc);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
