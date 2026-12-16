<?php

namespace tests\RavenDB\Test\MailingList\_QueryingOnAPrefixTest;

use RavenDB\Documents\Queries\SearchOperator;
use tests\RavenDB\RemoteTestBase;

class QueryingOnAPrefixTest extends RemoteTestBase
{
    public function testCanIndexAndQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new SampleData_Index())->execute($store);

            $session = $store->openSession();
            try {
                $sampleData = new SampleData();
                $sampleData->setName("Ayende");
                $session->store($sampleData);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $result = $session->query(SampleData::class, SampleData_Index::class)
                    ->search("name", "A*", SearchOperator::and())
                    ->waitForNonStaleResults()
                    ->firstOrDefault();

                $this->assertNotNull($result);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
