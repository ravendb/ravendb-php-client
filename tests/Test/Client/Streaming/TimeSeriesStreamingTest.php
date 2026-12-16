<?php

namespace tests\RavenDB\Test\Client\Streaming;

use DateTime;
use DateTimeZone;
use RavenDB\Documents\Commands\TimeSeriesStreamResult;
use RavenDB\Documents\Queries\TimeSeries\TimeSeriesAggregationResult;
use RavenDB\Documents\Session\TimeSeries\TimeSeriesEntry;
use RavenDB\Documents\Session\TimeSeries\TypedTimeSeriesEntry;
use RavenDB\Type\Duration;
use RavenDB\Utils\DateUtils;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;
use tests\RavenDB\Test\Client\TimeSeries\_TimeSeriesTypedSessionTest\HeartRateMeasure;

class TimeSeriesStreamingTest extends RemoteTestBase
{
    private static function baseline(): DateTime
    {
        $now = new DateTime('now', new DateTimeZone('UTC'));
        return DateTime::createFromFormat('Y-m-d H:i:s.v', $now->format('Y-m-d H:i:s.v'), new DateTimeZone('UTC'));
    }

    public function testCanStream(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseline = self::baseline();
            $session = $store->openSession();
            try {
                $session->store(new User(), 'karmel');
                $ts = $session->timeSeriesFor('karmel', 'heartrate');
                for ($i = 0; $i < 10; $i++) {
                    $ts->append(DateUtils::addMinutes($baseline, $i), $i, 'stream');
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $i = 0;
                /** @var TimeSeriesEntry $entry */
                foreach ($session->timeSeriesFor('karmel', 'heartrate')->stream() as $entry) {
                    $this->assertEquals(DateUtils::addMinutes($baseline, $i), $entry->getTimestamp());
                    $this->assertEquals($i, $entry->getValue());
                    $this->assertEquals('stream', $entry->getTag());
                    $i++;
                }
                $this->assertEquals(10, $i);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanStreamTyped(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseline = self::baseline();
            $session = $store->openSession();
            try {
                $session->store(new User(), 'karmel');
                $ts = $session->typedTimeSeriesFor(HeartRateMeasure::class, 'karmel');
                for ($i = 0; $i < 10; $i++) {
                    $ts->append(DateUtils::addMinutes($baseline, $i), HeartRateMeasure::create($i), 'stream');
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $i = 0;
                /** @var TypedTimeSeriesEntry $entry */
                foreach ($session->typedTimeSeriesFor(HeartRateMeasure::class, 'karmel')->stream() as $entry) {
                    $this->assertEquals(DateUtils::addMinutes($baseline, $i), $entry->getTimestamp());
                    $this->assertEquals($i, $entry->getValue()->getHeartRate());
                    $this->assertEquals('stream', $entry->getTag());
                    $i++;
                }
                $this->assertEquals(10, $i);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanStreamRawQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseline = self::baseline();
            $session = $store->openSession();
            try {
                $session->store(new User(), 'karmel');
                $session->store(new User(), 'karmel2');
                $ts = $session->typedTimeSeriesFor(HeartRateMeasure::class, 'karmel');
                $ts2 = $session->typedTimeSeriesFor(HeartRateMeasure::class, 'karmel2');
                for ($i = 0; $i < 10; $i++) {
                    $ts->append(DateUtils::addMinutes($baseline, $i), HeartRateMeasure::create($i), 'stream');
                    $ts2->append(DateUtils::addMinutes($baseline, $i), HeartRateMeasure::create($i * 2), 'stream');
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $tsQueryText = "from HeartRateMeasures\ngroup by '5 min'\nselect last()";

            $session = $store->openSession();
            try {
                $query = $session->advanced()->documentQuery(User::class)
                    ->selectTimeSeries(TimeSeriesAggregationResult::class, function ($b) use ($tsQueryText) {
                        $b->raw($tsQueryText);
                    });

                $documents = 0;
                /** @var TimeSeriesStreamResult $streamResult */
                foreach ($session->advanced()->stream($query) as $streamResult) {
                    $this->assertInstanceOf(TimeSeriesStreamResult::class, $streamResult);
                    $this->assertStringStartsWith('karmel', $streamResult->getId());

                    /** @var TimeSeriesAggregationResult $result */
                    $result = $streamResult->getResult();
                    $this->assertInstanceOf(TimeSeriesAggregationResult::class, $result);
                    $this->assertGreaterThan(0, count($result->getResults()));
                    foreach ($result->getResults() as $entry) {
                        $this->assertNotEmpty($entry->getLast());
                    }
                    $documents++;
                }
                $this->assertEquals(2, $documents);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanStreamTimeSeriesWithFromAndTo(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseline = self::baseline();
            $session = $store->openSession();
            try {
                $session->store(new User(), 'karmel');
                $ts = $session->timeSeriesFor('karmel', 'heartrate');
                for ($i = 0; $i < 10; $i++) {
                    $ts->append(DateUtils::addMinutes($baseline, $i), $i, 'stream');
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $i = 1;
                $entries = $session->timeSeriesFor('karmel', 'heartrate')
                    ->stream(DateUtils::addMinutes($baseline, 1), DateUtils::addMinutes($baseline, 9));
                foreach ($entries as $entry) {
                    $this->assertEquals(DateUtils::addMinutes($baseline, $i), $entry->getTimestamp());
                    $this->assertEquals($i, $entry->getValue());
                    $i++;
                }
                $this->assertEquals(10, $i);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testTimeSeriesStreamQueryWithOffsetShouldNotReturnPartialData(): void
    {
        $store = $this->getDocumentStore();
        try {
            $numOfEntries = 60;
            $baseline = self::baseline();
            $session = $store->openSession();
            try {
                $session->store(new User(), 'karmel');
                $ts = $session->timeSeriesFor('karmel', 'heartrate');
                for ($i = 0; $i < $numOfEntries; $i++) {
                    $ts->append(DateUtils::addMinutes($baseline, $i), $i);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $baselineWithOffset = DateUtils::addHours($baseline, 12);

                $i = 0;
                $entries = $session->timeSeriesFor('karmel', 'heartrate')
                    ->stream($baseline, DateUtils::addHours($baseline, 1), Duration::ofHours(12));
                foreach ($entries as $entry) {
                    $this->assertEquals(DateUtils::addMinutes($baselineWithOffset, $i), $entry->getTimestamp());
                    $this->assertEquals($i, $entry->getValue());
                    $i++;
                }
                $this->assertEquals($numOfEntries, $i);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
