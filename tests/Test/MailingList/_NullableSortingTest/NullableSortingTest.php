<?php

namespace tests\RavenDB\Test\MailingList\_NullableSortingTest;

use RavenDB\Documents\Session\OrderingType;
use tests\RavenDB\RemoteTestBase;

class NullableSortingTest extends RemoteTestBase
{
    public function testSortByNullableDecimal(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach ([10.20, 1.50, null, 4.20] as $price) {
                    $blog = new Blog();
                    $blog->setPrice($price);
                    $session->store($blog);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            (new Blog_Search())->execute($store);

            $session = $store->openSession();
            try {
                $result = $session->advanced()->documentQuery(Blog::class, Blog_Search::class)
                    ->waitForNonStaleResults()
                    ->orderBy("price", OrderingType::double())
                    ->toList();

                $ids = array_map(fn(Blog $b) => $b->getId(), $result);
                $this->assertEquals(["blogs/3-A", "blogs/2-A", "blogs/4-A", "blogs/1-A"], $ids);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
