<?php

namespace tests\RavenDB\Test\Bugs\_GeneratesCorrectTemporaryIndexTest;

use tests\RavenDB\RemoteTestBase;

class GeneratesCorrectTemporaryIndexTest extends RemoteTestBase
{
    public function testCanGenerateCorrectTemporaryIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $inner = new Inner();
                $inner->setFlag(true);

                $outer = new Outer();
                $outer->setInner($inner);

                $session->store($outer);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $outer = $session->query(Outer::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("inner.flag", true)
                    ->singleOrDefault();

                $this->assertNotNull($outer);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
