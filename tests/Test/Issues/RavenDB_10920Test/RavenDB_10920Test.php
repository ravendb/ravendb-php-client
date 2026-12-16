<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10920Test;

use RavenDB\Documents\Indexes\Spatial\SpatialRelation;
use RavenDB\Documents\Indexes\Spatial\SpatialUnits;
use RavenDB\Documents\Queries\Spatial\PointField;
use RavenDB\Documents\Session\DocumentQueryInterface;
use RavenDB\Documents\Session\DocumentSessionInterface;
use tests\RavenDB\RemoteTestBase;

class RavenDB_10920Test extends RemoteTestBase
{
    public function testCanOverrideDefaultUnitsWhenWktIsUsed(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(Point::create(10, 10));
                $session->store(Point::create(10.1, 10.1));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $query0 = self::withinShape($session, "CIRCLE(10 10 d=100)", null);
                $this->assertEquals("from 'Points' where spatial.within(spatial.point(latitude, longitude), spatial.wkt(\$p0))", $query0->getIndexQuery()->getQuery());

                $query1 = self::withinShape($session, "CIRCLE(10 10 d=10)", SpatialUnits::miles());
                $this->assertEquals("from 'Points' where spatial.within(spatial.point(latitude, longitude), spatial.wkt(\$p0, 'Miles'))", $query1->getIndexQuery()->getQuery());

                $results1 = $query1->toList();

                $query2 = self::withinShape($session, "CIRCLE(10 10 d=10)", SpatialUnits::kilometers());
                $this->assertEquals("from 'Points' where spatial.within(spatial.point(latitude, longitude), spatial.wkt(\$p0, 'Kilometers'))", $query2->getIndexQuery()->getQuery());

                $results2 = $query2->toList();

                $this->assertCount(2, $results1);
                $this->assertCount(1, $results2);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function withinShape(DocumentSessionInterface $session, string $shapeWkt, ?SpatialUnits $units): DocumentQueryInterface
    {
        return $session->query(Point::class)
            ->spatial(new PointField("latitude", "longitude"), function($f) use ($shapeWkt, $units) { return $f->relatesToShape($shapeWkt, SpatialRelation::within(), $units); });
    }
}
