<?php

namespace tests\RavenDB\Test\Issues;

use DateTime;
use RavenDB\Utils\DateUtils;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_14293Test extends RemoteTestBase
{
    public function testCanRemoveTimeSeriesEntry(): void
    {
        $store = $this->getDocumentStore();
        try {
            $now1 = new DateTime();

            $session = $store->openSession();
            try {
                $session->store(new User(), "users/ayende");
                $session->timeSeriesFor("users/ayende", "Heartrate")->append($now1, [59], "watches/fitbit");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->timeSeriesFor("users/ayende", "Heartrate")->deleteAt($now1);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertNull($session->timeSeriesFor("users/ayende", "Heartrate")->get());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testShouldNotAppendSameValueTwice(): void
    {
        $store = $this->getDocumentStore();
        try {
            $now1 = new DateTime();

            $session = $store->openSession();
            try {
                $session->store(new User(), "users/ayende");
                $session->timeSeriesFor("users/ayende", "Heartrate")->append($now1, [59], "watches/fitbit");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->timeSeriesFor("users/ayende", "Heartrate")->append($now1, [59], "watches/fitbit");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertCount(1, $session->timeSeriesFor("users/ayende", "Heartrate")->get());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanGetTimeSeriesRange(): void
    {
        $store = $this->getDocumentStore();
        try {
            $now1 = new DateTime();

            $session = $store->openSession();
            try {
                $session->store(new User(), "users/ayende");
                $tsf = $session->timeSeriesFor("users/ayende", "Heartrate");
                $tsf->append($now1, [59], "watches/fitbit");
                $tsf->append(DateUtils::addMinutes($now1, 5), [64], "watches/apple");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertCount(2, $session->timeSeriesFor("users/ayende", "Heartrate")->get($now1));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
