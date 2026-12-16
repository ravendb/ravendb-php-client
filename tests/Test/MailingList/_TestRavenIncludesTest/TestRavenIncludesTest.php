<?php

namespace tests\RavenDB\Test\MailingList\_TestRavenIncludesTest;

use tests\RavenDB\RemoteTestBase;

class TestRavenIncludesTest extends RemoteTestBase
{
    public function testCanIncludeRelatedDocuments(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new SampleData_Index())->execute($store);

            $name = "John Doe";

            $session = $store->openSession();
            try {
                $sampleData = new SampleData();
                $sampleData->setName($name);
                $session->store($sampleData);
                $sampleData->setIncludedId($sampleData->getId());
                $session->store(new IncludedData(), "IncludedDatas/" . $sampleData->getId());
                $session->saveChanges();
                $sampleDataId = $sampleData->getId();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                /** @var SampleData $sampleData */
                $sampleData = $session->query(SampleData::class, SampleData_Index::class)
                    ->include("includedId(IncludedDatas/)")
                    ->waitForNonStaleResults()
                    ->noCaching()
                    ->whereEquals("name", $name)
                    ->single();

                $this->assertTrue($session->advanced()->isLoaded("IncludedDatas/" . $sampleData->getId()), "Included data should be loaded");
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                /** @var SampleData $sampleData */
                $sampleData = $session->include("includedId(IncludedDatas/)")
                    ->load(SampleData::class, $sampleDataId);

                $this->assertNotNull($sampleData);
                $this->assertTrue($session->advanced()->isLoaded("IncludedDatas/" . $sampleData->getId()), "Included data should be loaded");
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
