<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Queries\TimeSeries\TimeSeriesAggregationResult;
use RavenDB\Documents\DocumentStore;
use RavenDB\Utils\DateUtils;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_15020Test extends RemoteTestBase
{
    private const VALUES = [
        43, 54, 56, 61, 62,
        66, 68, 69, 69, 70,
        71, 72, 77, 78, 79,
        85, 87, 88, 89, 93,
        95, 96, 98, 99, 99
    ];

    public function testCanUsePercentileInTimeSeriesQuery_RawQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeHourlyValues($store);

            $session = $store->openSession();
            try {
                /** @var TimeSeriesAggregationResult $result */
                $result = $session->advanced()->rawQuery(TimeSeriesAggregationResult::class,
                    "from Users select timeseries(from HeartRate select percentile(\$n))")
                    ->addParameter("n", 90)
                    ->first();

                $this->assertCount(1, $result->getResults());
                $this->assertEqualsWithDelta(98.4, $result->getResults()[0]->getPercentile()[0], 0.0001);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanUseSlopeInTimeSeriesQuery_Raw(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseline = DateUtils::today();

            $session = $store->openSession();
            try {
                $session->store(new User(), "users/1");
                $tsf = $session->timeSeriesFor("users/1", "HeartRate");
                for ($i = 0; $i < 24 * 60; $i++) {
                    $tsf->append(DateUtils::addMinutes($baseline, $i), $i * 100);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                /** @var TimeSeriesAggregationResult $result */
                $result = $session->advanced()->rawQuery(TimeSeriesAggregationResult::class,
                    "from Users as u select timeseries(from u.HeartRate group by 1 hour select slope())")
                    ->first();

                $this->assertCount(24, $result->getResults());

                $expected = 5900 / (60 * 60 * 1000);
                foreach ($result->getResults() as $rangeAggregation) {
                    $this->assertEqualsWithDelta($expected, $rangeAggregation->getSlope()[0], 0.0000001);
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanUseStdDevInTimeSeriesQuery_RawQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeHourlyValues($store);

            $session = $store->openSession();
            try {
                /** @var TimeSeriesAggregationResult $result */
                $result = $session->advanced()->rawQuery(TimeSeriesAggregationResult::class,
                    "from Users select timeseries(from HeartRate select stddev())")
                    ->first();

                $this->assertCount(1, $result->getResults());

                $mean = array_sum(self::VALUES) / count(self::VALUES);
                $sum = array_sum(array_map(fn($v) => ($v - $mean) * ($v - $mean), self::VALUES));
                $expected = sqrt($sum / (count(self::VALUES) - 1));

                $this->assertEqualsWithDelta($expected, $result->getResults()[0]->getStandardDeviation()[0], 0.0001);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storeHourlyValues(DocumentStore $store): void
    {
        $baseline = DateUtils::today();

        $session = $store->openSession();
        try {
            $session->store(new User(), "users/1");
            $tsf = $session->timeSeriesFor("users/1", "HeartRate");
            foreach (array_reverse(self::VALUES) as $i => $value) {
                $tsf->append(DateUtils::addHours($baseline, $i), $value);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
