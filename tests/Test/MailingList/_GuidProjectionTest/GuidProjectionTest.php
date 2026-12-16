<?php

namespace tests\RavenDB\Test\MailingList\_GuidProjectionTest;

use tests\RavenDB\RemoteTestBase;

class GuidProjectionTest extends RemoteTestBase
{
    public function testCanProjectGuids(): void
    {
        $guid = "4f5a2b9c-7d1e-4c3b-9a8f-0e6d5c4b3a21";

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $testView = new TestView();
                $testView->setTestField($guid);
                $session->store($testView);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $good = $session->query(TestView::class)
                    ->waitForNonStaleResults()
                    ->selectFields(TestView::class, "testField")
                    ->toList();
                $this->assertEquals($guid, $good[0]->getTestField());

                $error = $session->query(TestView::class)
                    ->waitForNonStaleResults()
                    ->selectFields(null, "testField")
                    ->toList();
                $this->assertEquals([$guid], $error);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
