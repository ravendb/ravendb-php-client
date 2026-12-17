<?php

namespace tests\RavenDB\Test\Issues\RavenDB_14361Test;

use RavenDB\Documents\Queries\QueryData;
use tests\RavenDB\RemoteTestBase;

class RavenDB_14361Test extends RemoteTestBase
{
    public function testCanProjectFromDictionaryByKeyWhereKeyHasDot_SessionQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $test = new TestDocument();
                $test->setName("aviv");
                $test->setHeaders([
                    "ABC.DEF" => "205fb229-2373-49da-9329-ab0c01096c6c",
                    "ABC.PQR" => "605fb229-2373-49da-9329-ab0c01096c6c"
                ]);
                $session->store($test);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $str = $session->query(TestDocument::class)
                    ->selectFields(null, "headers.'ABC.DEF'")
                    ->firstOrDefault();

                $this->assertEquals("205fb229-2373-49da-9329-ab0c01096c6c", $str);
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $f = $session->query(TestDocument::class)
                    ->selectFields(ValueProjection::class, new QueryData(["headers.'ABC.DEF'"], ["value"]))
                    ->firstOrDefault();

                $this->assertEquals("205fb229-2373-49da-9329-ab0c01096c6c", $f?->getValue());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
