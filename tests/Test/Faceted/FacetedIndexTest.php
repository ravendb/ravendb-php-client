<?php

namespace tests\RavenDB\Test\Faceted;

use DateTime;
use RavenDB\Documents\Queries\Facets\FacetSetup;
use RavenDB\Documents\Queries\Query;
use RavenDB\Documents\Session\DocumentQueryInterface;
use tests\RavenDB\Test\_FacetTestBase\Camera;
use tests\RavenDB\Test\_FacetTestBase\FacetTestBase;

class FacetedIndexTest extends FacetTestBase
{
    public function testCanPerformFacetedSearchRemotelyLazy(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::createCameraCostIndex($store);
            $cameras = self::getCameras(100);
            $this->insertCameraData($store, $cameras, false);

            $session = $store->openSession();
            try {
                $facetSetup = new FacetSetup();
                $facetSetup->setId("facets/CameraFacets");
                $facetSetup->setFacets([self::getFacets()[0]]);
                $facetSetup->setRangeFacets(array_slice(self::getFacets(), 1));
                $session->store($facetSetup);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $filters = [
                [
                    fn(DocumentQueryInterface $q) => $q->whereGreaterThanOrEqual("cost", 100.0)->andAlso()->whereLessThanOrEqual("cost", 300.0),
                    fn(Camera $c) => $c->getCost() >= 100 && $c->getCost() <= 300,
                ],
                [
                    fn(DocumentQueryInterface $q) => $q->whereGreaterThan("dateOfListing", new DateTime("2000-01-01")),
                    fn(Camera $c) => $c->getDateOfListing() > new DateTime("2000-01-01"),
                ],
                [
                    fn(DocumentQueryInterface $q) => $q->whereGreaterThan("megapixels", 5.0)->andAlso()->whereLessThan("cost", 500.0),
                    fn(Camera $c) => $c->getMegapixels() > 5.0 && $c->getCost() < 500,
                ],
            ];

            $session = $store->openSession();
            try {
                foreach ($filters as [$filter, $matches]) {
                    $oldRequests = $session->advanced()->getNumberOfRequests();

                    $facetResults = $filter($session->query(Camera::class, Query::index("CameraCost"))->waitForNonStaleResults())
                        ->aggregateUsing("facets/CameraFacets")
                        ->executeLazy();

                    $this->assertEquals($oldRequests, $session->advanced()->getNumberOfRequests());

                    $expected = [];
                    foreach ($cameras as $camera) {
                        if ($matches($camera)) {
                            $manufacturer = strtolower($camera->getManufacturer());
                            $expected[$manufacturer] = ($expected[$manufacturer] ?? 0) + 1;
                        }
                    }

                    $actual = [];
                    foreach ($facetResults->getValue()["manufacturer"]->getValues() as $value) {
                        $actual[$value->getRange()] = $value->getCount();
                    }

                    ksort($expected);
                    ksort($actual);
                    $this->assertEquals($expected, $actual);

                    $this->assertEquals($oldRequests + 1, $session->advanced()->getNumberOfRequests());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
