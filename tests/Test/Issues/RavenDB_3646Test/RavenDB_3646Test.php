<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3646Test;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Indexes\Spatial\SpatialUnits;
use RavenDB\Documents\Session\QueryStatistics;
use RavenDB\Documents\Queries\Spatial\SpatialCriteriaFactory;
use tests\RavenDB\RemoteTestBase;

class RavenDB_3646Test extends RemoteTestBase
{
    public function testQueryWithCustomize(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->prepare($store);

            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $query = $session->query(Events_SpatialIndexReduceResult::class, Events_SpatialIndex::class)
                    ->statistics($stats)
                    ->spatial('coordinates', fn(SpatialCriteriaFactory $f) => $f->withinRadius(10000, 1, 1, SpatialUnits::miles()))
                    ->selectFields(Event::class);

                $this->assertEquals(300, iterator_count($session->advanced()->stream($query)));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testQueryWithoutCustomize(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->prepare($store);

            $session = $store->openSession();
            try {
                $stats = new QueryStatistics();
                $query = $session->query(Events_SpatialIndexReduceResult::class, Events_SpatialIndex::class)
                    ->statistics($stats)
                    ->selectFields(Event::class);

                $this->assertEquals(300, iterator_count($session->advanced()->stream($query)));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function prepare(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            for ($i = 0; $i < 300; $i++) {
                $event = new Event();
                $event->name = 'e1' . $i;
                $event->latitude = 1;
                $event->longitude = 1;
                $session->store($event);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }

        (new Events_SpatialIndex())->execute($store);
        $this->waitForIndexing($store);
    }
}
