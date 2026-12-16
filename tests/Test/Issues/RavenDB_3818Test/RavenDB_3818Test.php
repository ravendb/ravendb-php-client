<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3818Test;

use RavenDB\Documents\Indexes\Spatial\SpatialUnits;
use tests\RavenDB\RemoteTestBase;

class RavenDB_3818Test extends RemoteTestBase
{
    public function testSparialSearchWithDistanceErrorPercent(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $defaultErrorQuery = $session->query(Entity::class, EntitySpatialIndex::class)
                    ->spatial("coordinates", function($x) { return $x->withinRadius(1, 55.675285554217, 12.556675672531128, SpatialUnits::kilometers(), 0.025); })
                    ->getIndexQuery()->getQuery();

                $this->assertEquals("from index 'EntitySpatialIndex' where spatial.within(coordinates, spatial.circle(\$p0, \$p1, \$p2, 'Kilometers'))", $defaultErrorQuery);

                $customErrorQuery = $session->query(Entity::class, EntitySpatialIndex::class)
                    ->spatial("coordinates", function($x) { return $x->withinRadius(1, 55.675285554217, 12.556675672531128, SpatialUnits::kilometers(), 0.01); })
                    ->getIndexQuery()->getQuery();

                $this->assertEquals("from index 'EntitySpatialIndex' where spatial.within(coordinates, spatial.circle(\$p0, \$p1, \$p2, 'Kilometers'), 0.01)", $customErrorQuery);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
