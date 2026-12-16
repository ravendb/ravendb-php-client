<?php

namespace tests\RavenDB\Test\MailingList\_RacielRodTest;

use DateTime;
use tests\RavenDB\RemoteTestBase;

class RacielRodTest extends RemoteTestBase
{
    public function testTimerTest(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (["1" => "Test1", "2" => "Test2"] as $activityId => $activityName) {
                    $activity = new Activity();
                    $activity->setId(strval($activityId));
                    $activity->setName($activityName);

                    $user = new User();
                    $user->setId("users/1");
                    $user->setName("Test User");

                    $timer = new Timer();
                    $timer->setActivity($activity);
                    $timer->setStart(new DateTime());
                    $timer->setUser($user);
                    $session->store($timer);
                }
                $session->saveChanges();

                $runningActivities = $session->query(Timer::class)
                    ->whereEquals("end", null)
                    ->andAlso()
                    ->whereEquals("user.id", "users/1")
                    ->selectFields(null, "activity.id")
                    ->waitForNonStaleResults()
                    ->toList();

                $this->assertCount(2, $runningActivities);
                $this->assertContains("1", $runningActivities);
                $this->assertContains("2", $runningActivities);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
