<?php

namespace tests\RavenDB\Test\Issues\RavenDB_11827Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_11827Test extends RemoteTestBase
{
    public function testCanIncrementOnNull(): void
    {
        $id = "data";

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new Data(), $id);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->advanced()->increment($id, "value", "something");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                /** @var Data $data */
                $data = $session->load(Data::class, $id);
                $this->assertEquals("something", $data->getValue());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
