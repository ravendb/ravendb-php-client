<?php

namespace tests\RavenDB\Test\Issues\RavenDB_6285Test;

use RavenDB\Type\Duration;
use tests\RavenDB\Infrastructure\Entity\Person;
use tests\RavenDB\RemoteTestBase;

class RavenDB_6285Test extends RemoteTestBase
{
    public function testBasicChangesApi(): void
    {
        $store = $this->getDocumentStore();
        try {
            $notified = false;

            $changes = $store->changes()->ensureConnectedNow();
            $observable = $changes->forAllDocuments();
            $observable->subscribe(function () use (&$notified) {
                $notified = true;
            });
            $observable->ensureSubscribedNow();

            $session = $store->openSession();
            try {
                $person = new Person();
                $person->setName("John");
                $session->store($person);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertTrue($changes->processChanges(Duration::ofSeconds(45), function () use (&$notified) {
                return $notified;
            }));
        } finally {
            $store->close();
        }
    }
}
