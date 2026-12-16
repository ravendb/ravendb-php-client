<?php

namespace tests\RavenDB\Test\MailingList\_VladTest;

use tests\RavenDB\RemoteTestBase;

class VladTest extends RemoteTestBase
{
    public function testReplication(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach ([1, 2, 3] as $i) {
                    $doc = new SampleDoc();
                    $doc->setNumber($i);
                    $doc->setName("Test " . $i);
                    $session->store($doc, "SampleDocs/" . $i);
                }
                $session->saveChanges();

                $session->query(SampleDoc::class)
                    ->selectFields(SampleDoc::class, "name", "number")
                    ->toList();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $doc = $session->load(SampleDoc::class, "SampleDocs/2");
                $session->delete($doc);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $selectGood = $session->query(SampleDoc::class)->toList();
                $this->assertCount(2, $selectGood);

                $selectBad = $session->query(SampleDoc::class)
                    ->selectFields(SampleDoc::class, "name", "number")
                    ->toList();
                $this->assertCount(2, $selectBad);

                $this->assertEquals(2, $session->query(SampleDoc::class)->count());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
