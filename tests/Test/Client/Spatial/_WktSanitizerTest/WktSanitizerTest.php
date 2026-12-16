<?php

namespace tests\RavenDB\Test\Client\Spatial\_WktSanitizerTest;

use RavenDB\Documents\Queries\Spatial\SpatialCriteriaFactory;
use tests\RavenDB\RemoteTestBase;

class WktSanitizerTest extends RemoteTestBase
{
    public function testServerIndexesThreeAndFourDimensionalPointsAsTwoDimensional(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new SpatialIndex())->execute($store);

            $session = $store->openSession();
            try {
                foreach ([
                    "POINT (50.8 50.8)",
                    "POINT (50.8 50.8 50.8)",
                    "POINT (50.8 50.8 50.8 50.8)",
                    "POINT Z (50.8 50.8 50.8)",
                    "POINT M (50.8 50.8 50.8)",
                    "POINT ZM (50.8 50.8 50.8 50.8)",
                ] as $wkt) {
                    $doc = new SpatialDoc();
                    $doc->setWkt($wkt);
                    $session->store($doc);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $matches = $session->query(SpatialDoc::class, SpatialIndex::class)
                    ->spatial("wkt", function (SpatialCriteriaFactory $factory) {
                        return $factory->withinRadius(150, 50.8, 50.8);
                    })
                    ->count();

                $this->assertEquals(6, $matches);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
