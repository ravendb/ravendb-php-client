<?php

namespace tests\RavenDB\Test\Client\TimeSeries;

use DateTime;
use DateTimeZone;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\TimeSeries\GetMultipleTimeSeriesOperation;
use RavenDB\Documents\Operations\TimeSeries\TimeSeriesDetails;
use RavenDB\Documents\Operations\TimeSeries\TimeSeriesRange;
use RavenDB\Documents\Operations\TimeSeries\TimeSeriesRangeResultList;
use RavenDB\Documents\Session\InMemoryDocumentSessionOperations;
use RavenDB\Documents\Session\TimeSeries\TimeSeriesEntry;
use RavenDB\Documents\Session\TimeSeries\TimeSeriesEntryArray;
use RavenDB\Utils\DateUtils;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class TimeSeriesSessionTest extends RemoteTestBase
{
    public function testCanCreateSimpleTimeSeries(): void
    {
        $store = $this->getDocumentStore();
        try {

            $baseLine = DateUtils::truncateDayOfMonth(new DateTime());

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Oren");
                $session->store($user, "users/ayende");

                $session->timeSeriesFor("users/ayende", "Heartrate")
                        ->append(DateUtils::addMinutes($baseLine, 1), 59, "watches/fitbit");

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                /** @var TimeSeriesEntry $val */
                 $val = $session->timeSeriesFor("users/ayende", "Heartrate")
                        ->get(null, null)[0];

                 $this->assertEquals([ 59 ], $val->getValues());
                 $this->assertEquals("watches/fitbit", $val->getTag());
                 $this->assertEquals(DateUtils::addMinutes($baseLine, 1), $val->getTimestamp());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanCreateSimpleTimeSeries2(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseLine = DateUtils::truncateDayOfMonth(new DateTime());

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Oren");
                $session->store($user, "users/ayende");

                $tsf = $session->timeSeriesFor("users/ayende", "Heartrate");
                $tsf->append(DateUtils::addMinutes($baseLine, 1), 59, "watches/fitbit");
                $tsf->append(DateUtils::addMinutes($baseLine, 2), 60, "watches/fitbit");
                $tsf->append(DateUtils::addMinutes($baseLine, 3), 61, "watches/fitbit");

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $val = $session->timeSeriesFor("users/ayende", "Heartrate")
                        ->get(null, null);
                $this->assertCount(3, $val);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testTimeSeriesShouldBeCaseInsensitiveAndKeepOriginalCasing(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseLine = DateUtils::truncateDayOfMonth(new DateTime());

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Oren");
                $session->store($user, "users/ayende");

                $session->timeSeriesFor("users/ayende", "Heartrate")
                        ->append(DateUtils::addMinutes($baseLine, 1), 59, "watches/fitbit");

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->timeSeriesFor("users/ayende", "HeartRate")
                        ->append(DateUtils::addMinutes($baseLine, 2), 60, "watches/fitbit");

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $user = $session->load(get_class($user), "users/ayende");
                /** @var TimeSeriesEntryArray $val */
                $val = $session->timeSeriesFor("users/ayende", "heartrate")
                        ->get();

                $this->assertEquals([ 59 ], $val[0]->getValues());
                $this->assertEquals("watches/fitbit", $val[0]->getTag());
                $this->assertEquals(DateUtils::addMinutes($baseLine, 1), $val[0]->getTimestamp());

                $this->assertEquals([ 60 ], $val[1]->getValues());
                $this->assertEquals("watches/fitbit", $val[1]->getTag());
                $this->assertEquals(DateUtils::addMinutes($baseLine, 2), $val[1]->getTimestamp());

                $this->assertCount(1, $session->advanced()->getTimeSeriesFor($user));
                $this->assertContains("Heartrate", $session->advanced()->getTimeSeriesFor($user));

            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->timeSeriesFor("users/ayende", "HeartRatE")
                        ->delete();
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->timeSeriesFor("users/ayende", "HeArtRate")
                        ->append(DateUtils::addMinutes($baseLine, 3), 61, "watches/fitbit");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $user = $session->load(get_class($user), "users/ayende");
                $vals = $session->timeSeriesFor("users/ayende", "heartrate")
                        ->get();
                $this->assertCount(1, $vals);

                /** @var TimeSeriesEntry $val */
                $val = $vals[0];

                $this->assertEquals([ 61 ], $val->getValues());
                $this->assertEquals("watches/fitbit", $val->getTag());
                $this->assertEquals(DateUtils::addMinutes($baseLine, 3), $val->getTimestamp());


                $timeSeries = $session->advanced()->getTimeSeriesFor($user);
                $this->assertCount(1, $timeSeries);
                $this->assertContains("HeArtRate", $timeSeries);

            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanDeleteTimestamp(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseLine = DateUtils::truncateDayOfMonth(new DateTime());

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Oren");
                $session->store($user, "users/ayende");

                $tsf = $session->timeSeriesFor("users/ayende", "Heartrate");
                $tsf->append(DateUtils::addMinutes($baseLine, 1), 59, "watches/fitbit");
                $tsf->append(DateUtils::addMinutes($baseLine, 2), 69, "watches/fitbit");
                $tsf->append(DateUtils::addMinutes($baseLine, 3), 79, "watches/fitbit");

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Oren");
                $session->store($user, "users/ayende");
                $session->timeSeriesFor("users/ayende", "Heartrate")
                        ->deleteAt(DateUtils::addMinutes($baseLine, 2));

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                /** @var TimeSeriesEntryArray $vals */
                $vals = $session->timeSeriesFor("users/ayende", "Heartrate")
                        ->get(null, null);

                $this->assertCount(2, $vals);

                $this->assertEquals([ 59 ], $vals[0]->getValues());
                $this->assertEquals("watches/fitbit", $vals[0]->getTag());
                $this->assertEquals(DateUtils::addMinutes($baseLine, 1), $vals[0]->getTimestamp());

                $this->assertEquals([ 79 ], $vals[1]->getValues());
                $this->assertEquals("watches/fitbit", $vals[1]->getTag());
                $this->assertEquals(DateUtils::addMinutes($baseLine, 3), $vals[1]->getTimestamp());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testUsingDifferentTags(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseLine = DateUtils::truncateDayOfMonth(new DateTime());

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Oren");
                $session->store($user, "users/ayende");

                $tsf = $session->timeSeriesFor("users/ayende", "Heartrate");
                $tsf->append(DateUtils::addMinutes($baseLine, 1), 59, "watches/fitbit");
                $tsf->append(DateUtils::addMinutes($baseLine, 2), 70, "watches/apple");

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $vals = $session->timeSeriesFor("users/ayende", "Heartrate")
                        ->get(null, null);

                $this->assertCount(2, $vals);

                $this->assertEquals([ 59 ], $vals[0]->getValues());
                $this->assertEquals("watches/fitbit", $vals[0]->getTag());
                $this->assertEquals(DateUtils::addMinutes($baseLine, 1), $vals[0]->getTimestamp());

                $this->assertEquals([ 70 ], $vals[1]->getValues());
                $this->assertEquals("watches/apple", $vals[1]->getTag());
                $this->assertEquals(DateUtils::addMinutes($baseLine, 2), $vals[1]->getTimestamp());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testUsingDifferentNumberOfValues_SmallToLarge(): void
    {
        $store = $this->getDocumentStore();
        try {

            $baseLine = DateUtils::truncateDayOfMonth(new DateTime());

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Oren");
                $session->store($user, "users/ayende");

                $tsf = $session->timeSeriesFor("users/ayende", "Heartrate");
                $tsf->append(DateUtils::addMinutes($baseLine, 1), 59, "watches/fitbit");
                $tsf->append(DateUtils::addMinutes($baseLine, 2), [ 70, 120, 80 ], "watches/apple");
                $tsf->append(DateUtils::addMinutes($baseLine, 3), 69, "watches/fitbit");

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $vals = $session->timeSeriesFor("users/ayende", "Heartrate")
                        ->get(null, null);

                $this->assertCount(3, $vals);

                $this->assertEquals([ 59 ], $vals[0]->getValues());
                $this->assertEquals("watches/fitbit", $vals[0]->getTag());
                $this->assertEquals(DateUtils::addMinutes($baseLine, 1), $vals[0]->getTimestamp());

                $this->assertEquals([ 70, 120, 80 ], $vals[1]->getValues());
                $this->assertEquals("watches/apple", $vals[1]->getTag());
                $this->assertEquals(DateUtils::addMinutes($baseLine, 2), $vals[1]->getTimestamp());

                $this->assertEquals([ 69 ], $vals[2]->getValues());
                $this->assertEquals("watches/fitbit", $vals[2]->getTag());
                $this->assertEquals(DateUtils::addMinutes($baseLine, 3), $vals[2]->getTimestamp());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testUsingDifferentNumberOfValues_LargeToSmall(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseLine = DateUtils::truncateDayOfMonth(new DateTime());

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Oren");
                $session->store($user, "users/ayende");

                $tsf = $session->timeSeriesFor("users/ayende", "Heartrate");
                $tsf->append(DateUtils::addMinutes($baseLine, 1), [ 70, 120, 80 ], "watches/apple");
                $tsf->append(DateUtils::addMinutes($baseLine, 2), 59, "watches/fitbit");
                $tsf->append(DateUtils::addMinutes($baseLine, 3), 69, "watches/fitbit");

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $vals = $session->timeSeriesFor("users/ayende", "Heartrate")
                        ->get(null, null);

                $this->assertCount(3, $vals);

                $this->assertEquals([ 70, 120, 80 ], $vals[0]->getValues());
                $this->assertEquals("watches/apple", $vals[0]->getTag());
                $this->assertEquals(DateUtils::addMinutes($baseLine, 1), $vals[0]->getTimestamp());

                $this->assertEquals([ 59 ], $vals[1]->getValues());
                $this->assertEquals("watches/fitbit", $vals[1]->getTag());
                $this->assertEquals(DateUtils::addMinutes($baseLine, 2), $vals[1]->getTimestamp());

                $this->assertEquals([ 69 ], $vals[2]->getValues());
                $this->assertEquals("watches/fitbit", $vals[2]->getTag());
                $this->assertEquals(DateUtils::addMinutes($baseLine, 3), $vals[2]->getTimestamp());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanStoreAndReadMultipleTimestamps(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseLine = DateUtils::truncateDayOfMonth(new DateTime());

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Oren");
                $session->store($user, "users/ayende");

                $tsf = $session->timeSeriesFor("users/ayende", "Heartrate");
                $tsf->append(DateUtils::addMinutes($baseLine, 1), [ 59 ], "watches/fitbit");

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $tsf = $session->timeSeriesFor("users/ayende", "Heartrate");
                $tsf->append(DateUtils::addMinutes($baseLine, 2), 61, "watches/fitbit");
                $tsf->append(DateUtils::addMinutes($baseLine, 3), 62, "watches/apple-watch");

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $vals = $session->timeSeriesFor("users/ayende", "Heartrate")
                        ->get(null, null);

                $this->assertCount(3, $vals);

                $this->assertEquals([ 59 ], $vals[0]->getValues());
                $this->assertEquals("watches/fitbit", $vals[0]->getTag());
                $this->assertEquals(DateUtils::addMinutes($baseLine, 1), $vals[0]->getTimestamp());

                $this->assertEquals([ 61 ], $vals[1]->getValues());
                $this->assertEquals("watches/fitbit", $vals[1]->getTag());
                $this->assertEquals(DateUtils::addMinutes($baseLine, 2), $vals[1]->getTimestamp());

                $this->assertEquals([ 62 ], $vals[2]->getValues());
                $this->assertEquals("watches/apple-watch", $vals[2]->getTag());
                $this->assertEquals(DateUtils::addMinutes($baseLine, 3), $vals[2]->getTimestamp());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanStoreLargeNumberOfValues(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseLine = DateUtils::truncateDayOfMonth(new DateTime());

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Oren");
                $session->store($user, "users/ayende");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $offset = 0;

            for ($i = 0; $i < 10; $i++) {
                $session = $store->openSession();
                try {
                    $tsf = $session->timeSeriesFor("users/ayende", "Heartrate");
                    for ($j = 0; $j < 1000; $j++) {
                        $tsf->append(DateUtils::addMinutes($baseLine, $offset++), [ $offset ], "watches/fitbit");
                    }

                    $session->saveChanges();
                } finally {
                    $session->close();
                }
            }

            $session = $store->openSession();
            try {
                $vals = $session->timeSeriesFor("users/ayende", "Heartrate")
                        ->get(null, null);

                $this->assertCount(10000, $vals);

                for ($i = 0; $i < 10000; $i++) {
                    $this->assertEquals(DateUtils::addMinutes($baseLine, $i), $vals[$i]->getTimestamp());
                    $this->assertEquals(1 + $i, $vals[$i]->getValues()[0]);
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanStoreValuesOutOfOrder(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseLine = DateUtils::truncateDayOfMonth(new DateTime());

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Oren");
                $session->store($user, "users/ayende");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $retries = 1000;

            $offset = 0;

            $session = $store->openSession();
            try {
                $tsf = $session->timeSeriesFor("users/ayende", "Heartrate");
                for ($j = 0; $j < $retries; $j++) {

                    $tsf->append(DateUtils::addMinutes($baseLine, $offset), [ $offset ], "watches/fitbit");

                    $offset += 5;
                }

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $offset = 1;

            $session = $store->openSession();
            try {
                $tsf = $session->timeSeriesFor("users/ayende", "Heartrate");
                $vals = $tsf->get(null, null);
                $this->assertCount($retries, $vals);


                for ($j = 0; $j < $retries; $j++) {
                    $tsf->append(DateUtils::addMinutes($baseLine, $offset), [ $offset ], "watches/fitbit");
                    $offset += 5;
                }

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $vals = $session->timeSeriesFor("users/ayende", "Heartrate")
                        ->get(null, null);

                $this->assertCount(2 * $retries, $vals);

                $offset = 0;
                for ($i = 0; $i < $retries; $i++) {
                    $this->assertEquals(DateUtils::addMinutes($baseLine, $offset), $vals[$i]->getTimestamp());
                    $this->assertEquals($offset, $vals[$i]->getValues()[0]);

                    $offset++;
                    $i++;

                    $this->assertEquals(DateUtils::addMinutes($baseLine, $offset), $vals[$i]->getTimestamp());
                    $this->assertEquals($offset, $vals[$i]->getValues()[0]);

                    $offset += 4;
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanRequestNonExistingTimeSeriesRange(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseLine = DateUtils::truncateDayOfMonth(new DateTime());

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Oren");
                $session->store($user, "users/ayende");
                $tsf = $session->timeSeriesFor("users/ayende", "Heartrate");
                $tsf->append($baseLine, 58, "watches/fitbit");
                $tsf->append(DateUtils::addMinutes($baseLine, 10), 60, "watches/fitbit");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                /** @var array<TimeSeriesEntry>  $vals */
                $vals = $session->timeSeriesFor("users/ayende", "Heartrate")
                        ->get(DateUtils::addMinutes($baseLine, -10), DateUtils::addMinutes($baseLine, -5));

                $this->assertEmpty($vals);

                $vals = $session->timeSeriesFor("users/ayende", "Heartrate")
                        ->get(DateUtils::addMinutes($baseLine, 5), DateUtils::addMinutes($baseLine, 9));

                $this->assertEmpty($vals);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanGetTimeSeriesNames(): void
    {
        $baseLine = DateUtils::truncateDayOfMonth(new DateTime());

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $session->store($user, "users/karmel");
                $session->timeSeriesFor("users/karmel", "Nasdaq2")
                        ->append(new DateTime(), 7547.31, "web");

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->timeSeriesFor("users/karmel", "Heartrate2")
                        ->append(new DateTime(), 7547.31, "web");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->store(new User(), "users/ayende");
                $session->timeSeriesFor("users/ayende", "Nasdaq")
                        ->append(new DateTime(), 7547.31, "web");

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->timeSeriesFor("users/ayende", "Heartrate")
                        ->append(DateUtils::addMinutes(new DateTime(), 1), 58, "fitbit");

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $user = $session->load(get_class($user), "users/ayende");
                $tsNames = $session->advanced()->getTimeSeriesFor($user);
                $this->assertCount(2, $tsNames);

                // should be sorted
                $this->assertEquals("Heartrate", $tsNames[0]);
                $this->assertEquals("Nasdaq", $tsNames[1]);
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->timeSeriesFor("users/ayende", "heartrate")  // putting ts name as lower cased
                    ->append(DateUtils::addMinutes($baseLine, 1), 58, "fitbit");

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $user = $session->load(get_class($user), "users/ayende");
                $tsNames = $session->advanced()->getTimeSeriesFor($user);
                $this->assertCount(2, $tsNames);

                // should preserve original casing
                $this->assertEquals("Heartrate", $tsNames[0]);
                $this->assertEquals("Nasdaq", $tsNames[1]);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanGetTimeSeriesNames2(): void
    {
        $baseLine = DateUtils::truncateDayOfMonth(new DateTime());

        $store = $this->getDocumentStore();
        try {

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Oren");
                $session->store($user, "users/ayende");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $offset = 0;

            for ($i = 0; $i < 100; $i++) {
                $sessions = $store->openSession();
                try {
                    $tsf = $sessions->timeSeriesFor("users/ayende", "Heartrate");

                    for ($j = 0; $j < 1000; $j++) {
                        $tsf->append(DateUtils::addMinutes($baseLine, $offset++), $offset, "watches/fitbit");
                    }

                    $sessions->saveChanges();
                } finally {
                    $session->close();
                }
            }

            $offset = 0;

            for ($i = 0; $i < 100; $i++) {
                $session = $store->openSession();
                try {
                    $tsf = $session->timeSeriesFor("users/ayende", "Pulse");

                    for ($j = 0; $j < 1000; $j++) {
                        $tsf->append(DateUtils::addMinutes($baseLine, $offset++), $offset, "watches/fitbit");
                    }
                    $session->saveChanges();
                } finally {
                    $session->close();
                }
            }

            $session = $store->openSession();
            try {
                $vals = $session->timeSeriesFor("users/ayende", "Heartrate")
                        ->get(null, null);

                $this->assertCount(100000, $vals);

                for ($i = 0; $i < 100000; $i++) {
                    $this->assertEquals(DateUtils::addMinutes($baseLine, $i), $vals[$i]->getTimestamp());
                    $this->assertEquals(1 + $i, $vals[$i]->getValues()[0]);
                }
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $vals = $session->timeSeriesFor("users/ayende", "Pulse")
                        ->get(null, null);
                $this->assertCount(100000, $vals);

                for ($i = 0; $i < 100000; $i++) {
                    $this->assertEquals(DateUtils::addMinutes($baseLine, $i), $vals[$i]->getTimestamp());
                    $this->assertEquals(1 + $i, $vals[$i]->getValue());
                }
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $user = $session->load(get_class($user), "users/ayende");
                $tsNames = $session->advanced()->getTimeSeriesFor($user);

//                 should be sorted
                $this->assertEquals("Heartrate", $tsNames[0]);
                $this->assertEquals("Pulse", $tsNames[1]);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testsShouldDeleteTimeSeriesUponDocumentDeletion(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseLine = DateUtils::truncateDayOfMonth(new DateTime());

            $id = "users/ayende";

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Oren");
                $session->store($user, $id);

                $timeSeriesFor = $session->timeSeriesFor($id, "Heartrate");
                $timeSeriesFor->append(DateUtils::addMinutes($baseLine, 1), 59, "watches/fitbit");
                $timeSeriesFor->append(DateUtils::addMinutes($baseLine, 2), 59, "watches/fitbit");

                $session->timeSeriesFor($id, "Heartrate2")
                        ->append(DateUtils::addMinutes($baseLine, 1), 59, "watches/apple");

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->delete($id);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                /** @var array<TimeSeriesEntry> $vals */
                $vals = $session
                    ->timeSeriesFor($id, "Heartrate")
                    ->get(null, null);

                $this->assertNull($vals);

                $vals = $session->timeSeriesFor($id, "Heartrate2")
                        ->get(null, null);
                $this->assertNull($vals);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanSkipAndTakeTimeSeries(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseLine = DateUtils::truncateDayOfMonth(new DateTime());

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Oren");
                $session->store($user, "users/ayende");

                $tsf = $session->timeSeriesFor("users/ayende", "Heartrate");

                for ($i = 0; $i < 100; $i++) {
                    $tsf->append(DateUtils::addMinutes($baseLine, $i), 100 + $i, "watches/fitbit");
                }

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $vals = $session->timeSeriesFor("users/ayende", "Heartrate")
                        ->get(null, null, null, 5, 20);

                $this->assertCount(20, $vals);

                for ($i = 0; $i < count($vals); $i++) {
                    $this->assertEquals(DateUtils::addMinutes($baseLine, 5 + $i), $vals[$i]->getTimestamp());
                    $this->assertEquals(105 + $i, $vals[$i]->getValue());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testShouldEvictTimeSeriesUponEntityEviction(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseLine = DateUtils::truncateDayOfMonth(new DateTime());

            $documentId = "users/ayende";

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("Oren");

                $session->store($user, $documentId);

                $tsf = $session->timeSeriesFor($documentId, "Heartrate");

                for ($i = 0; $i < 60; $i++) {
                    $tsf->append(DateUtils::addMinutes($baseLine, $i), 100 + $i, "watches/fitbit");
                }

                $tsf = $session->timeSeriesFor($documentId, "BloodPressure");

                for ($i = 0; $i < 10; $i++) {
                    $tsf->append(DateUtils::addMinutes($baseLine, $i), [ 120 - $i, 80 + $i], "watches/apple");
                }

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $user = $session->load(get_class($user), $documentId);

                $tsf = $session->timeSeriesFor($user, "Heartrate");

                $vals = $tsf->get($baseLine, DateUtils::addMinutes($baseLine, 10));

                $this->assertCount(11, $vals);

                $vals = $tsf->get(DateUtils::addMinutes($baseLine, 20), DateUtils::addMinutes($baseLine, 50));

                $this->assertCount(31, $vals);

                $tsf = $session->timeSeriesFor($user, "BloodPressure");
                $vals = $tsf->get();

                $this->assertCount(10, $vals);

                /** @var InMemoryDocumentSessionOperations $sessionOperations */
                $sessionOperations = $session;

                $this->assertCount(1, $sessionOperations->getTimeSeriesByDocId());

                /** @var array<TimeSeriesRangeResultList> $cache */
                $cache = $sessionOperations->getTimeSeriesByDocId()[$documentId];
                $this->assertCount(2, $cache);

                /** @var TimeSeriesRangeResultList $ranges */
                $ranges = $cache["Heartrate"];
                $this->assertCount(2, $ranges);

                $this->assertEquals($baseLine, $ranges[0]->getFrom());
                $this->assertEquals(DateUtils::addMinutes($baseLine, 10), $ranges[0]->getTo());
                $this->assertCount(11, $ranges[0]->getEntries());

                $this->assertEquals(DateUtils::addMinutes($baseLine, 20), $ranges[1]->getFrom());
                $this->assertEquals(DateUtils::addMinutes($baseLine, 50), $ranges[1]->getTo());
                $this->assertCount(31, $ranges[1]->getEntries());

                /** @var TimeSeriesRangeResultList $ranges */
                $ranges = $cache["BloodPressure"];
                $this->assertCount(1, $ranges);

                $this->assertNull($ranges[0]->getFrom());
                $this->assertNull($ranges[0]->getTo());
                $this->assertCount(10, $ranges[0]->getEntries());

                $session->advanced()->evict($user);

                $this->assertArrayNotHasKey($documentId, $sessionOperations->getTimeSeriesByDocId());
                $this->assertEmpty($sessionOperations->getTimeSeriesByDocId());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testGetAllTimeSeriesNamesWhenNoTimeSeriesTimeSeriesTypedSessionTest(): void
    {
        $store = $this->getDocumentStore();
        try {

            $session = $store->openSession();
            try {
                $user = new User();
                $session->store($user, "users/karmel");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $user = $session->load(get_class($user), "users/karmel");
                $tsNames = $session->advanced()->getTimeSeriesFor($user);
                $this->assertEmpty($tsNames);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testGetSingleTimeSeriesWhenNoTimeSeries(): void
    {
        $store = $this->getDocumentStore();
        try {

            $session = $store->openSession();
            try {
                $user = new User();
                $session->store($user, "users/karmel");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $user = $session->load(get_class($user), "users/karmel");
                $ts = $session->timeSeriesFor($user, "unicorns")
                        ->get();
                $this->assertNull($ts);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanDeleteWithoutProvidingFromAndToDates(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseLine = DateUtils::truncateDayOfMonth(new DateTime());

            $docId = "users/ayende";

            $session = $store->openSession();
            try {
                $session->store(new User(), $docId);

                $tsf = $session->timeSeriesFor($docId, "HeartRate");
                $tsf2 = $session->timeSeriesFor($docId, "BloodPressure");
                $tsf3 = $session->timeSeriesFor($docId, "BodyTemperature");

                for ($j = 0; $j < 100; $j++) {
                    $tsf->append(DateUtils::addMinutes($baseLine, $j), $j);
                    $tsf2->append(DateUtils::addMinutes($baseLine, $j), $j);
                    $tsf3->append(DateUtils::addMinutes($baseLine, $j), $j);
                }

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $tsf = $session->timeSeriesFor($docId, "Heartrate");

                $entries = $tsf->get();
                $this->assertCount(100, $entries);

                // null From, To
                $tsf->delete();
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $entries = $session->timeSeriesFor($docId, "Heartrate")->get();
                $this->assertNull($entries);
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $tsf = $session->timeSeriesFor($docId, "BloodPressure");

                $entries = $tsf->get();
                $this->assertCount(100, $entries);

                // null to
                $tsf->delete(DateUtils::addMinutes($baseLine, 50), null);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $entries = $session->timeSeriesFor($docId, "BloodPressure")
                        ->get();
                $this->assertCount(50, $entries);
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $tsf = $session->timeSeriesFor($docId, "BodyTemperature");

                $entries = $tsf->get();
                $this->assertCount(100, $entries);

                // null from
                $tsf->delete(null, DateUtils::addMinutes($baseLine, 19));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $entries = $session->timeSeriesFor($docId, "BodyTemperature")
                        ->get();

                $this->assertCount(80, $entries);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanDeleteTimestamp3(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseline = DateUtils::today();
            $this->appendHeartrates($store, $baseline, [1 => 59, 2 => 69, 3 => 79, 4 => 89, 5 => 99]);

            $this->deleteHeartratesAt($store, DateUtils::addMinutes($baseline, 2), DateUtils::addMinutes($baseline, 3));
            $this->assertEquals([59, 89, 99], $this->heartrateValues($store));

            $this->deleteHeartratesAt($store, DateUtils::addMinutes($baseline, 4));
            $this->assertEquals([59, 99], $this->heartrateValues($store));
        } finally {
            $store->close();
        }
    }

    public function testCanDeleteTimestamp4(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseline = DateUtils::today();
            $this->appendHeartrates($store, $baseline, [1 => 59, 2 => 69, 3 => 79]);

            $this->deleteHeartratesAt($store, DateUtils::addMinutes($baseline, 2));
            $this->assertEquals([59, 79], $this->heartrateValues($store));
        } finally {
            $store->close();
        }
    }

    public function testUsingDifferentNumberOfValues_SmallToLargeSplit(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseline = DateUtils::today();
            $this->appendHeartrates($store, $baseline, [1 => 59, 4 => 89, 5 => 99]);

            $session = $store->openSession();
            try {
                $tsf = $session->timeSeriesFor("users/ayende", "Heartrate");
                $tsf->append(DateUtils::addMinutes($baseline, 2), [69]);
                $tsf->append(DateUtils::addMinutes($baseline, 3), [79, 666]);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $vals = $session->timeSeriesFor("users/ayende", "Heartrate")->get();

                $this->assertCount(5, $vals);
                $expected = [[59], [69], [79, 666], [89], [99]];
                foreach ($expected as $index => $values) {
                    $this->assertEquals($values, $vals[$index]->getValues());
                    $this->assertEquals(DateUtils::addMinutes($baseline, $index + 1), $vals[$index]->getTimestamp());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanUseLocalDateTimeWhenRequestingTimeSeriesRange(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseline = DateUtils::today();
            $this->appendHeartrates($store, $baseline, range(0, 9));

            for ($i = 0; $i < 10; $i++) {
                $session = $store->openSession();
                try {
                    $vals = $session->timeSeriesFor("users/ayende", "Heartrate")->get(DateUtils::addMinutes($baseline, $i));
                    $this->assertCount(10 - $i, $vals);
                    foreach ($vals as $j => $val) {
                        $this->assertEquals([$j + $i], $val->getValues());
                    }
                } finally {
                    $session->close();
                }
            }

            $maxTimeStamp = DateUtils::addMinutes($baseline, 9);
            for ($i = 1; $i < 10; $i++) {
                $session = $store->openSession();
                try {
                    $vals = $session->timeSeriesFor("users/ayende", "Heartrate")->get($baseline, DateUtils::addMinutes($maxTimeStamp, -$i));
                    $this->assertCount(10 - $i, $vals);
                    foreach ($vals as $j => $val) {
                        $this->assertEquals([$j], $val->getValues());
                    }
                } finally {
                    $session->close();
                }
            }
        } finally {
            $store->close();
        }
    }

    public function testCanGetTimeSeriesRange(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->appendMonthlyHeartrates($store);

            foreach (self::timeSeriesRangeCases() as [$from, $to, $expected]) {
                $session = $store->openSession();
                try {
                    $this->assertCount($expected, $session->timeSeriesFor("users/ayende", "Heartrate")->get($from, $to));
                } finally {
                    $session->close();
                }
            }
        } finally {
            $store->close();
        }
    }

    public function testCanGetMultipleTimeSeriesRange(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->appendMonthlyHeartrates($store);

            $cases = self::timeSeriesRangeCases();
            $ranges = array_map(fn($case) => new TimeSeriesRange("Heartrate", $case[0], $case[1]), $cases);

            /** @var TimeSeriesDetails $results */
            $results = $store->operations()->send(new GetMultipleTimeSeriesOperation("users/ayende", $ranges));

            foreach ($cases as $index => [$from, $to, $expected]) {
                $rangeResult = $results->getValues()["Heartrate"][$index];
                $this->assertEquals($from, $rangeResult->getFrom());
                $this->assertEquals($to, $rangeResult->getTo());
                $this->assertCount($expected, $rangeResult->getEntries());
            }
        } finally {
            $store->close();
        }
    }

    private static function timeSeriesRangeCases(): array
    {
        $january = new DateTime('2020-01-01', new DateTimeZone('UTC'));
        $february = new DateTime('2020-02-01', new DateTimeZone('UTC'));
        return [
            [null, null, 4],
            [$january, null, 3],
            [null, $february, 3],
            [$january, $february, 2],
        ];
    }

    private function appendMonthlyHeartrates(DocumentStoreInterface $store): void
    {
        $baseline = new DateTime('2019-12-01', new DateTimeZone('UTC'));

        $session = $store->openSession();
        try {
            $session->store(new User(), "users/ayende");
            $tsf = $session->timeSeriesFor("users/ayende", "Heartrate");
            $tsf->append($baseline, [58], "watches/fitbit");
            for ($month = 1; $month <= 3; $month++) {
                $tsf->append(DateUtils::addMonths($baseline, $month), [60], "watches/fitbit");
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private function appendHeartrates(DocumentStoreInterface $store, DateTime $baseline, array $valuesByMinute): void
    {
        $session = $store->openSession();
        try {
            $session->store(new User(), "users/ayende");
            $tsf = $session->timeSeriesFor("users/ayende", "Heartrate");
            foreach ($valuesByMinute as $minute => $value) {
                $tsf->append(DateUtils::addMinutes($baseline, $minute), $value);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private function deleteHeartratesAt(DocumentStoreInterface $store, DateTime ...$timestamps): void
    {
        $session = $store->openSession();
        try {
            foreach ($timestamps as $timestamp) {
                $session->timeSeriesFor("users/ayende", "Heartrate")->deleteAt($timestamp);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private function heartrateValues(DocumentStoreInterface $store): array
    {
        $session = $store->openSession();
        try {
            return array_map(fn($entry) => $entry->getValue(), $session->timeSeriesFor("users/ayende", "Heartrate")->get()->getArrayCopy());
        } finally {
            $session->close();
        }
    }
}
