<?php

namespace tests\RavenDB\Test\MailingList\_StifTest;

use RavenDB\Documents\DocumentStore;
use tests\RavenDB\RemoteTestBase;

class StifTest extends RemoteTestBase
{
    protected function customizeStore(DocumentStore &$store): void
    {
        $store->getConventions()->setSaveEnumsAsIntegers(true);
    }

    public function testGetDummyDoc(): void
    {
        $id = "00000000-0000-0001-0000-010000000000";

        $store = $this->getDocumentStore();
        try {
            (new MyDocIndex())->execute($store);

            $session = $store->openSession();
            try {
                $doc = new MyDoc();
                $doc->setId($id);
                $doc->setMessage("some dummy message");
                $session->store($doc);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $docFetched = $session->load(MyDoc::class, $id);
                $this->assertNotNull($docFetched);
                $this->assertSame(LogTypeEnum::Usage, $docFetched->getType());

                $docs = $session->query(MyDoc::class)->waitForNonStaleResults()->toList();
                $this->assertCount(1, $docs);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
