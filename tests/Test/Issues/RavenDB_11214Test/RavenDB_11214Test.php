<?php

namespace tests\RavenDB\Test\Issues\RavenDB_11214Test;

use RavenDB\Documents\Indexes\Spatial\SpatialUnits;
use RavenDB\Documents\Queries\Spatial\PointField;
use RavenDB\Exceptions\IllegalStateException;
use tests\RavenDB\RemoteTestBase;

class RavenDB_11214Test extends RemoteTestBase
{
    public function testBetterExceptionWhenDynamicSpatialFieldIsUsedOnStaticIndexQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $this->expectException(IllegalStateException::class);
                $this->expectExceptionMessage("Cannot execute query method 'spatial'");

                $session->query(Location::class, "Locations")
                    ->spatial(new PointField("latitude", "longitude"), function($f) { return $f->withinRadius(30, 32.56829122491778, 34.953954053921734, SpatialUnits::kilometers()); })
                    ->whereEquals("description", "Dor beach")
                    ->single();
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
