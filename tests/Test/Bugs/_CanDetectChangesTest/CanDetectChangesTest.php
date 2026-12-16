<?php

namespace tests\RavenDB\Test\Bugs\_CanDetectChangesTest;

use DateTime;
use RavenDB\Documents\DocumentStoreInterface;
use tests\RavenDB\RemoteTestBase;

class CanDetectChangesTest extends RemoteTestBase
{
    public function testCanDetectChangesOnNewItem(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(self::registration());
                $this->assertTrue($session->advanced()->hasChanges());
                $session->saveChanges();
                $this->assertFalse($session->advanced()->hasChanges());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanDetectChangesOnExistingItem(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::storeRegistrations($store, 1);

            $session = $store->openSession();
            try {
                $registration = $session->load(Registration::class, "registrations/1-A");
                $this->assertFalse($session->advanced()->hasChanged($registration));
                $this->assertFalse($session->advanced()->hasChanges());
                $registration->setRegisteredAt(new DateTime("2010-02-01"));
                $this->assertTrue($session->advanced()->hasChanges());
                $this->assertTrue($session->advanced()->hasChanged($registration));
                $session->saveChanges();
                $this->assertFalse($session->advanced()->hasChanges());
                $this->assertFalse($session->advanced()->hasChanged($registration));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanDetectChangesOnExistingItemFromQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::storeRegistrations($store, 1);

            $session = $store->openSession();
            try {
                $registration = $session->advanced()->documentQuery(Registration::class)
                    ->waitForNonStaleResults()
                    ->single();
                $this->assertFalse($session->advanced()->hasChanges());
                $this->assertFalse($session->advanced()->hasChanged($registration));
                $registration->setRegisteredAt(new DateTime("2010-02-01"));
                $this->assertTrue($session->advanced()->hasChanges());
                $this->assertTrue($session->advanced()->hasChanged($registration));
                $session->saveChanges();
                $this->assertFalse($session->advanced()->hasChanges());
                $this->assertFalse($session->advanced()->hasChanged($registration));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testWillNotCreateNewDocuments(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::storeRegistrations($store, 2);

            $session = $store->openSession();
            try {
                for ($i = 0; $i < 15; $i++) {
                    $session->advanced()->documentQuery(Registration::class)->waitForNonStaleResults()->toList();

                    $session->saveChanges();
                }
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $count = $session->advanced()->documentQuery(Registration::class)
                    ->waitForNonStaleResults()
                    ->countLazily();
                $this->assertEquals(2, $count->getValue());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function registration(): Registration
    {
        $registration = new Registration();
        $registration->setRegisteredAt(new DateTime("2010-01-01"));
        return $registration;
    }

    private static function storeRegistrations(DocumentStoreInterface $store, int $count): void
    {
        $session = $store->openSession();
        try {
            for ($i = 0; $i < $count; $i++) {
                $session->store(self::registration());
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
