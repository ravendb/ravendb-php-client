<?php

namespace tests\RavenDB\Test\Querying\Core\Entities;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Queries\Facets\Facet;
use RavenDB\Documents\Queries\Facets\FacetResultArray;
use RavenDB\Documents\Queries\Facets\FacetSetup;
use RavenDB\Documents\Queries\Facets\RangeFacet;

class CameraFacets
{
    public const array ALL_CAMERAS_COUNTS = [
        "manufacturer" => ["manufacturer1" => 5, "manufacturer2" => 5],
        "cost" => [
            "cost <= 200" => 3,
            "cost >= 300 and cost <= 400" => 2,
            "cost >= 500 and cost <= 600" => 2,
            "cost >= 700 and cost <= 800" => 2,
            "cost >= 900" => 1,
        ],
        "megapixels" => [
            "megapixels <= 3" => 4,
            "megapixels >= 4 and megapixels <= 7" => 4,
            "megapixels >= 8 and megapixels <= 10" => 2,
            "megapixels >= 11" => 0,
        ],
    ];

    public static function storeCamerasAndFacetSetup(DocumentStoreInterface $store): void
    {
        (new CameraCost())->execute($store);

        $session = $store->openSession();
        try {
            for ($i = 0; $i < 10; $i++) {
                $camera = new Camera();
                $camera->setManufacturer($i % 2 == 0 ? "Manufacturer1" : "Manufacturer2");
                $camera->setCost($i * 100.0);
                $camera->setMegapixels($i * 1.0);
                $session->store($camera, "cameras/" . $i);
            }

            $facet = new Facet();
            $facet->setFieldName("manufacturer");

            $costRanges = new RangeFacet();
            $costRanges->setRanges(array_keys(self::ALL_CAMERAS_COUNTS["cost"]));

            $megapixelsRanges = new RangeFacet();
            $megapixelsRanges->setRanges(array_keys(self::ALL_CAMERAS_COUNTS["megapixels"]));

            $facetSetup = new FacetSetup();
            $facetSetup->setId("facets/CameraFacets");
            $facetSetup->setFacets([$facet]);
            $facetSetup->setRangeFacets([$costRanges, $megapixelsRanges]);
            $session->store($facetSetup);

            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    public static function countsOf(FacetResultArray $facetResults): array
    {
        $counts = [];
        foreach ($facetResults as $name => $facetResult) {
            foreach ($facetResult->getValues() as $value) {
                $counts[$name][$value->getRange()] = $value->getCount();
            }
        }
        return $counts;
    }
}
