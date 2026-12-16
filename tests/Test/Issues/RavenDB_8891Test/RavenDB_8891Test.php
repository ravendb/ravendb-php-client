<?php

namespace tests\RavenDB\Test\Issues\RavenDB_8891Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_8891Test extends RemoteTestBase
{
    public function testCan_query_multidimentional_array(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $song = new Song();
                $song->setTags([["Elektro House", "100"]]);
                $session->store($song);
                $session->saveChanges();

                $results = $session->advanced()->rawQuery(Song::class, 'from Songs where tags[][] == "Elektro House"')
                    ->waitForNonStaleResults()
                    ->toList();
                $this->assertCount(1, $results);

                $query = $session->query(Song::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("tags", "Elektro House");
                $this->assertEquals('from \'Songs\' where tags = $p0', $query->toString());
                $this->assertCount(1, $query->toList());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCan_query_3_dimensional_array_via_client(): void
    {
        $this->assertAlbumFoundBy("tags3D", [[["Elektro House", "100"]]]);
    }

    public function testCan_query_4_dimensional_array_via_client(): void
    {
        $this->assertAlbumFoundBy("tags4D", [[[["Elektro House", "100"]]]]);
    }

    private function assertAlbumFoundBy(string $field, array $tags): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $album = new Album();
                $field === "tags3D" ? $album->setTags3D($tags) : $album->setTags4D($tags);
                $session->store($album);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $query = $session->query(Album::class)->whereEquals($field, "Elektro House");
                $this->assertEquals("from 'Albums' where " . $field . ' = $p0', $query->toString());
                $this->assertCount(1, $query->toList());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
