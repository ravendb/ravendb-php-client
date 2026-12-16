<?php

namespace tests\RavenDB\Test\MailingList\_RavenCountTest;

use tests\RavenDB\RemoteTestBase;

class RavenCountTest extends RemoteTestBase
{
    public function testCount(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (["abc", "123"] as $prop1) {
                    $document = new TestDocument();
                    $document->setProp1($prop1);
                    $document->setProp2("xyz");
                    $session->store($document);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $first = $session->query(TestDocument::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("prop1", "abc")
                    ->andAlso()
                    ->whereEquals("prop2", "xyz")
                    ->count();

                $second = $session->query(TestDocument::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("prop1", "abc")
                    ->whereEquals("prop2", "xyz")
                    ->count();

                $this->assertEquals(1, $first);
                $this->assertEquals($first, $second);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
