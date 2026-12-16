<?php

namespace tests\RavenDB\Test\Issues;

use DateTime;
use RavenDB\Documents\Session\DocumentSessionInterface;
use RavenDB\Utils\DateUtils;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_19545Test extends RemoteTestBase
{
    private const DOC_ID = "user/1";
    private const TIME_SERIES_NAME = "HeartRates";
    private const TAG = "watches/fitbit";

    public function testRemovingTimeSeriesEntryShouldAffectCache(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new User(), self::DOC_ID);
                $session->timeSeriesFor(self::DOC_ID, self::TIME_SERIES_NAME)
                    ->append(DateUtils::addHours(DateUtils::today(), 23), [67], self::TAG);
                $session->saveChanges();

                $this->assertCount(1, $session->timeSeriesFor(self::DOC_ID, self::TIME_SERIES_NAME)->get());

                $session->timeSeriesFor(self::DOC_ID, self::TIME_SERIES_NAME)->delete();
                $session->saveChanges();

                $this->assertNull($session->timeSeriesFor(self::DOC_ID, self::TIME_SERIES_NAME)->get());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testRemovingTimeSeriesEntryShouldAffectCache2(): void
    {
        $this->assertDeleteAffectsCache(
            fn(DateTime $baseline) => [self::justAfter($baseline, 9), DateUtils::addDays($baseline, 11)],
            fn(DateTime $baseline) => [self::justAfter($baseline, 3), DateUtils::addDays($baseline, 8)],
            5,
            fn(DateTime $baseline) => [DateUtils::addDays($baseline, 4), DateUtils::addDays($baseline, 7)],
            6
        );
    }

    public function testRemovingTimeSeriesEntryShouldAffectCache3(): void
    {
        $this->assertDeleteAffectsCache(
            fn(DateTime $baseline) => [self::justAfter($baseline, 9), DateUtils::addDays($baseline, 11)],
            fn(DateTime $baseline) => [null, DateUtils::addDays($baseline, 8)],
            8,
            fn(DateTime $baseline) => [null, DateUtils::addDays($baseline, 7)],
            3
        );
    }

    public function testRemovingTimeSeriesEntryShouldAffectCache4(): void
    {
        $this->assertDeleteAffectsCache(
            fn(DateTime $baseline) => [self::justAfter($baseline, 9), DateUtils::addDays($baseline, 11)],
            fn(DateTime $baseline) => [self::justAfter($baseline, 1), null],
            9,
            fn(DateTime $baseline) => [DateUtils::addDays($baseline, 6), null],
            5
        );
    }

    private function assertDeleteAffectsCache(
        callable $firstRange,
        callable $secondRange,
        int $expectedInSecondRange,
        callable $deleteRange,
        int $expectedAfterDelete
    ): void {
        $store = $this->getDocumentStore();
        try {
            $baseline = DateUtils::now()->setTime((int) DateUtils::now()->format("H"), 0);

            $session = $store->openSession();
            try {
                $session->store(new User(), self::DOC_ID);
                $tsf = $session->timeSeriesFor(self::DOC_ID, self::TIME_SERIES_NAME);
                for ($i = 1; $i <= 10; $i++) {
                    $tsf->append(DateUtils::addDays($baseline, $i), $i, self::TAG);
                    $session->saveChanges();
                }

                $this->assertCount(1, $this->get($session, $firstRange($baseline)));
                $this->assertCount($expectedInSecondRange, $this->get($session, $secondRange($baseline)));

                [$from, $to] = $deleteRange($baseline);
                $session->timeSeriesFor(self::DOC_ID, self::TIME_SERIES_NAME)->delete($from, $to);
                $session->saveChanges();

                $this->assertCount($expectedAfterDelete, $session->timeSeriesFor(self::DOC_ID, self::TIME_SERIES_NAME)->get());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function justAfter(DateTime $baseline, int $days): DateTime
    {
        return DateUtils::addSeconds(DateUtils::addDays($baseline, $days), 1);
    }

    private function get(DocumentSessionInterface $session, array $range): ?array
    {
        [$from, $to] = $range;
        return $session->timeSeriesFor(self::DOC_ID, self::TIME_SERIES_NAME)->get($from, $to)?->getArrayCopy();
    }
}
