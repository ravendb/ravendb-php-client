<?php

namespace tests\RavenDB\Test\Querying\Core\_SearchingTest;

use tests\RavenDB\RemoteTestBase;
use tests\RavenDB\Test\Querying\Core\Entities\Camera;
use tests\RavenDB\Test\Querying\Core\Entities\CameraCost;
use tests\RavenDB\Test\Querying\Core\Entities\CameraFacets;

class SearchingTest extends RemoteTestBase
{
    public function testCanPerformFacetedSearchAndLazyFacatedSearch(): void
    {
        $store = $this->getDocumentStore();
        try {
            CameraFacets::storeCamerasAndFacetSetup($store);
            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $facetResults = $session->query(Camera::class, CameraCost::class)
                    ->aggregateUsing("facets/CameraFacets")
                    ->execute();

                $this->assertSame(CameraFacets::ALL_CAMERAS_COUNTS, CameraFacets::countsOf($facetResults));

                $lazyFacetResults = $session->query(Camera::class, CameraCost::class)
                    ->aggregateUsing("facets/CameraFacets")
                    ->executeLazy();

                $this->assertFalse($lazyFacetResults->isValueCreated());

                $this->assertSame(CameraFacets::ALL_CAMERAS_COUNTS, CameraFacets::countsOf($lazyFacetResults->getValue()));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
