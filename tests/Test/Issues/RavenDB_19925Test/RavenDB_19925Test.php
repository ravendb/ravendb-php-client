<?php

namespace tests\RavenDB\Test\Issues\RavenDB_19925Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_19925Test extends RemoteTestBase
{
    public function testCanProjectArrayFromDocument(): void
    {
        $id = "testdocument";

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                for ($x = 0; $x < 4; $x++) {
                    $doc = new DocWithArray();
                    $doc->setId($id . "/" . $x);
                    $doc->setArrayStr(["hello"]);
                    $session->store($doc);
                }

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $stringArrays = $session->query(DocWithArray::class)
                    ->selectFields(null, "arrayStr")
                    ->toArray();

                $this->assertCount(4, $stringArrays);
                $this->assertEquals(["hello"], $stringArrays[0]);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
