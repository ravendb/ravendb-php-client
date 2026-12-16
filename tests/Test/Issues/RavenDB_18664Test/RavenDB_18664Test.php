<?php

namespace tests\RavenDB\Test\Issues\RavenDB_18664Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_18664Test extends RemoteTestBase
{
    public function testGivenADocument_WhenAnEmptyListIsPassedToCheckIfIdsExist_QueryShouldReturnZeroResults(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $testDocument = new TestDocument();
                $testDocument->setComment("TestDoc1");
                $session->store($testDocument);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $count = $session->query(TestDocument::class)
                    ->whereIn("id", [])
                    ->count();
                $this->assertEquals(0, $count);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
