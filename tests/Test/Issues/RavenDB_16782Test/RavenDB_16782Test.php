<?php

namespace tests\RavenDB\Test\Issues\RavenDB_16782Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_16782Test extends RemoteTestBase
{
    public function testShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            $dateTime = "2015-10-17T13:28:17-05:00";

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setDateTime($dateTime);
                $session->store($user);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $result = $session->query(User::class)->whereEquals("dateTime", $dateTime)->toList();
                $this->assertCount(1, $result);

                $result = $session->query(User::class)->whereEquals("dateTime", "2015-10-17T13:28:17-04:00")->toList();
                $this->assertCount(0, $result);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
