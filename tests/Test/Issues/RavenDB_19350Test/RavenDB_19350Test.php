<?php

namespace tests\RavenDB\Test\Issues\RavenDB_19350Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_19350Test extends RemoteTestBase
{
    public function testCanStreamProjectionWithMultipleResultsPerDocument(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $a = new Item();
                $a->n = 'a';
                $b = new Item();
                $b->n = 'b';

                $item = new Item();
                $item->inners = [$a, $b];
                $session->store($item);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $query = $session->advanced()->rawQuery(null, "declare function project(o) {\n    return o.inners;\n}\nfrom Items as o\nselect project(o)");

                $this->assertEquals(2, iterator_count($session->advanced()->stream($query)));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
