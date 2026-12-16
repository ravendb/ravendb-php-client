<?php

namespace tests\RavenDB\Test\MailingList\_LuceneSearchSampleTest;

use RavenDB\Documents\Session\DocumentQueryInterface;
use tests\RavenDB\RemoteTestBase;

class LuceneSearchSampleTest extends RemoteTestBase
{
    public function testLuceneSearchTest(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new SampleSearchIndex())->execute($store);

            $session = $store->openSession();
            try {
                $sampleModel = new SampleModel();
                $sampleModel->setId("NotNull");
                $sampleModel->setNullableInt(1);
                $session->store($sampleModel);

                $sampleModel2 = new SampleModel2();
                $sampleModel2->setId("WithNull");
                $session->store($sampleModel2);

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $filters = [
                    fn(DocumentQueryInterface $q) => $q->whereEquals("nullableInt", 1),
                    fn(DocumentQueryInterface $q) => $q->whereGreaterThan("nullableInt", 0),
                    fn(DocumentQueryInterface $q) => $q->whereGreaterThanOrEqual("nullableInt", 1),
                    fn(DocumentQueryInterface $q) => $q->whereBetween("nullableInt", 0, 2),
                    fn(DocumentQueryInterface $q) => $q->whereLessThan("nullableInt", 2),
                    fn(DocumentQueryInterface $q) => $q->whereLessThanOrEqual("nullableInt", 1),
                ];

                foreach ($filters as $filter) {
                    $query = $session->advanced()->documentQuery(SampleIndexView::class, SampleSearchIndex::class);
                    $result = $filter($query)->waitForNonStaleResults()->toList();

                    $this->assertCount(1, $result);
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
