<?php

namespace tests\RavenDB\Test\MailingList\_WhereInQueryTest;

use RavenDB\Documents\DocumentStoreInterface;
use tests\RavenDB\RemoteTestBase;

class WhereInQueryTest extends RemoteTestBase
{
    public function testQueryShouldReturn2Results(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->createData($store);

            $session = $store->openSession();
            try {
                $results = $session->advanced()->documentQuery(TestDocument::class, TestIndex::class)
                    ->whereEquals("firstName", "FirstName1")
                    ->orElse()
                    ->whereEquals("lastName", "LastName2")
                    ->waitForNonStaleResults()
                    ->toList();

                $this->assertCount(2, $results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testQueryUsingWhereInShouldReturn2Results(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->createData($store);

            $session = $store->openSession();
            try {
                $results = $session->advanced()->documentQuery(TestDocument::class, TestIndex::class)
                    ->whereIn("firstName", ["FirstName1"])
                    ->orElse()
                    ->whereIn("lastName", ["LastName2"])
                    ->waitForNonStaleResults()
                    ->toList();

                $this->assertCount(2, $results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function createData(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            foreach ([1, 2, 3] as $i) {
                $document = new TestDocument();
                $document->setId("Doc" . $i);
                $document->setFirstName("FirstName" . $i);
                $document->setLastName("LastName" . $i);
                $session->store($document);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }

        (new TestIndex())->execute($store);
    }
}
