<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Queries\Spatial\PointField;
use tests\RavenDB\RemoteTestBase;
use tests\RavenDB\Test\Issues\RavenDB_8328Test\Item;

class RavenDB_9693Test extends RemoteTestBase
{
    public function testOrderByDistanceShouldGenerateQueryProperly(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $query = $session->query(Item::class)
                    ->whereEquals("name", "John")
                    ->spatial(new PointField("latitude", "longitude"), fn($f) => $f->withinRadius(10, 10, 10))
                    ->orderByDistanceDescending("someField", 10, 10);

                $this->assertEquals(
                    "from 'Items' where name = \$p0 and spatial.within(spatial.point(latitude, longitude), spatial.circle(\$p1, \$p2, \$p3)) order by spatial.distance(someField, spatial.point(\$p4, \$p5)) desc",
                    $query->getIndexQuery()->getQuery()
                );
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
