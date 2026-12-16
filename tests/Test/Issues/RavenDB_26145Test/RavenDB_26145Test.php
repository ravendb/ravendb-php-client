<?php

namespace tests\RavenDB\Test\Issues\RavenDB_26145Test;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\Indexes\DeleteIndexOperation;
use RavenDB\Documents\Queries\Spatial\DynamicSpatialField;
use RavenDB\Documents\Queries\Spatial\PointField;
use RavenDB\Documents\Queries\Spatial\WktField;
use RavenDB\Documents\Session\QueryStatistics;
use tests\RavenDB\RemoteTestBase;

class RavenDB_26145Test extends RemoteTestBase
{
    public function testSpatialPointAutoIndexCanWorkWithDocumentQuery(): void
    {
        $this->assertOrdersByDistanceOnAutoIndex(
            new PointField("location.latitude", "location.longitude"),
            "Auto/Documents/BySpatial.point(location.latitude|location.longitude)"
        );
    }

    public function testSpatialWktPointAutoIndexCanWorkWithDocumentQuery(): void
    {
        $this->assertOrdersByDistanceOnAutoIndex(
            new WktField("location.wkt"),
            "Auto/Documents/BySpatial.wkt(location.wkt)"
        );
    }

    private function assertOrdersByDistanceOnAutoIndex(DynamicSpatialField $field, string $expectedIndexName): void
    {
        $store = $this->getStoreWithDocuments();
        try {
            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $result = $session->query(Document::class)
                    ->waitForNonStaleResults()
                    ->statistics($stats)
                    ->orderByDistance($field, 0, 0)
                    ->toList();

                $this->assertEquals($expectedIndexName, $stats->getIndexName());
                $this->assertEquals(["close", "far"], array_map(fn(Document $x) => $x->getName(), $result));

                $store->maintenance()->send(new DeleteIndexOperation($stats->getIndexName()));

                $stats = new QueryStatistics();
                $result = $session->query(Document::class)
                    ->waitForNonStaleResults()
                    ->statistics($stats)
                    ->orderByDistanceDescending($field, 0, 0)
                    ->toList();

                $this->assertEquals($expectedIndexName, $stats->getIndexName());
                $this->assertEquals(["far", "close"], array_map(fn(Document $x) => $x->getName(), $result));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function getStoreWithDocuments(): DocumentStoreInterface
    {
        $store = $this->getDocumentStore();
        $session = $store->openSession();
        try {
            foreach (["far" => 50, "close" => 10] as $name => $coordinate) {
                $document = new Document();
                $document->setName($name);
                $document->setLocation(Location::of($coordinate, $coordinate));
                $session->store($document);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
        return $store;
    }
}
