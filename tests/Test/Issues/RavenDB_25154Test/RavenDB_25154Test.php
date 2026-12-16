<?php

namespace tests\RavenDB\Test\Issues\RavenDB_25154Test;

use RavenDB\Documents\Commands\Batches\BatchTrackChangesCommandData;
use RavenDB\Documents\DocumentStore;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Session\DocumentSessionInterface;
use RavenDB\Documents\Session\OptimisticConcurrencyMode;
use RavenDB\Documents\Session\SaveChangesData;
use RavenDB\Documents\Session\SessionOptions;
use RavenDB\Exceptions\ConcurrencyException;
use tests\RavenDB\Infrastructure\Entity\Address;
use tests\RavenDB\Infrastructure\TestRunGuard;
use tests\RavenDB\RemoteTestBase;

class RavenDB_25154Test extends RemoteTestBase
{
    private const string JERRY = "employees/1-A";
    private const string EGOR = "employees/2-A";

    private ?OptimisticConcurrencyMode $conventionsMode = null;

    protected function setUp(): void
    {
        parent::setUp();
        if (version_compare(TestRunGuard::getServerVersionAsString(), "7.2", "<")) {
            $this->markTestSkipped("BatchTrackChanges requires RavenDB 7.2 or later.");
        }
    }

    protected function customizeStore(DocumentStore &$store): void
    {
        if ($this->conventionsMode !== null) {
            $store->getConventions()->setOptimisticConcurrencyMode($this->conventionsMode);
        }
    }

    private static function options(OptimisticConcurrencyMode $mode): SessionOptions
    {
        $options = new SessionOptions();
        $options->setOptimisticConcurrencyMode($mode);
        return $options;
    }

    private static function address(?string $city = null, ?string $street = null): Address
    {
        $address = new Address();
        $address->setCity($city);
        $address->setStreet($street);
        return $address;
    }

    private static function storeJerryAndEgor(DocumentStoreInterface $store, bool $withJerry = true): void
    {
        $session = $store->openSession();
        try {
            if ($withJerry) {
                $session->store(new Employee("Jerry"), self::JERRY);
            }
            $session->store(new Employee("Egor", self::address(street: "Ahad Ha'am")), self::EGOR);
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private static function modifyEgorInSession(DocumentSessionInterface $session): void
    {
        $session->load(Employee::class, self::EGOR)->setAddress(self::address(street: "Mul HaHof Village"));
    }

    private static function modifyInBackground(DocumentStoreInterface $store, string $id, callable $change): string
    {
        $session = $store->openSession();
        try {
            $entity = $session->load(Employee::class, $id) ?? new Employee();
            $change($entity);
            $session->store($entity, $id);
            $session->saveChanges();
            return $session->advanced()->getChangeVectorFor($entity);
        } finally {
            $session->close();
        }
    }

    private static function moveJerryToHadera(DocumentStoreInterface $store): string
    {
        return self::modifyInBackground($store, self::JERRY, function (Employee $e) {
            $e->setAddress(self::address(city: "Hadera"));
        });
    }

    private function assertConcurrencyViolation(
        DocumentSessionInterface $session,
        string $messagePart,
        string $id = self::JERRY,
        ?string $actual = null,
        ?string $expected = null
    ): void {
        try {
            $session->saveChanges();
        } catch (ConcurrencyException $e) {
            $this->assertStringContainsString($messagePart, $e->getMessage());
            $this->assertEquals($id, $e->getId());
            if ($actual !== null) {
                $this->assertSame($actual, $e->getActualChangeVector());
            }
            if ($expected !== null) {
                $this->assertSame($expected, $e->getExpectedChangeVector());
            }
            return;
        }
        $this->fail("Expected ConcurrencyException for " . $id);
    }

    private function assertStored(DocumentStoreInterface $store, string $egorStreet, ?string $jerryCity, bool $jerryExists = true): void
    {
        $session = $store->openSession();
        try {
            $egor = $session->load(Employee::class, self::EGOR);
            $this->assertEquals("Egor", $egor->getFirstName());
            $this->assertEquals($egorStreet, $egor->getAddress()->getStreet());

            $jerry = $session->load(Employee::class, self::JERRY);
            if (!$jerryExists) {
                $this->assertNull($jerry);
                return;
            }
            $this->assertEquals($jerryCity, $jerry->getAddress()?->getCity());
        } finally {
            $session->close();
        }
    }

    private static function trackedIdsSentToServer(SaveChangesData $data): array
    {
        foreach ($data->getSessionCommands() as $command) {
            if ($command instanceof BatchTrackChangesCommandData) {
                return array_keys((array) $command->serialize(null)['TrackedEntities']);
            }
        }
        return [];
    }

    public function testShouldThrowWhenTrackedEntityWasChangedInBackgroundSession(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::storeJerryAndEgor($store);

            $session = $store->openSession(self::options(OptimisticConcurrencyMode::writesAndReads()));
            try {
                $jerry = $session->load(Employee::class, self::JERRY);
                self::modifyEgorInSession($session);
                $expected = $session->advanced()->getChangeVectorFor($jerry);

                $actual = self::moveJerryToHadera($store);

                $this->assertConcurrencyViolation($session, "Document '" . self::JERRY . "' has been modified", actual: $actual, expected: $expected);
            } finally {
                $session->close();
            }

            $this->assertStored($store, "Ahad Ha'am", "Hadera");
        } finally {
            $store->close();
        }
    }

    public function testShouldThrowWhenNoCommandsInSessionButTrackedEntityWasChangedInBackgroundSession(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::storeJerryAndEgor($store);

            $session = $store->openSession(self::options(OptimisticConcurrencyMode::writesAndReads()));
            try {
                $jerry = $session->load(Employee::class, self::JERRY);
                self::modifyEgorInSession($session);
                $expected = $session->advanced()->getChangeVectorFor($jerry);
                $session->saveChanges();

                $actual = self::moveJerryToHadera($store);

                $this->assertConcurrencyViolation($session, "Document '" . self::JERRY . "' has been modified", actual: $actual, expected: $expected);
            } finally {
                $session->close();
            }

            $this->assertStored($store, "Mul HaHof Village", "Hadera");
        } finally {
            $store->close();
        }
    }

    public function testShouldThrowWhenTrackedEntityIsNullButThenWasAddedInBackgroundSession(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::storeJerryAndEgor($store, withJerry: false);

            $session = $store->openSession(self::options(OptimisticConcurrencyMode::writesAndReads()));
            try {
                $this->assertNull($session->load(Employee::class, self::JERRY));
                self::modifyEgorInSession($session);

                $actual = self::modifyInBackground($store, self::JERRY, function (Employee $e) {
                    $e->setFirstName("Jerry");
                    $e->setAddress(self::address(city: "Hadera"));
                });

                $this->assertConcurrencyViolation($session, "Document '" . self::JERRY . "' has been modified", actual: $actual, expected: "");
            } finally {
                $session->close();
            }

            $this->assertStored($store, "Ahad Ha'am", "Hadera");
        } finally {
            $store->close();
        }
    }

    public function testShouldThrowWhenTrackedEntityDeletedByEntityButThenWasEditedInBackgroundSession(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::storeJerryAndEgor($store);

            $session = $store->openSession(self::options(OptimisticConcurrencyMode::writesAndReads()));
            try {
                $jerry = $session->load(Employee::class, self::JERRY);
                $session->delete($jerry);
                self::modifyEgorInSession($session);
                $expected = $session->advanced()->getChangeVectorFor($jerry);

                $actual = self::moveJerryToHadera($store);

                $this->assertConcurrencyViolation(
                    $session,
                    "Document " . self::JERRY . " has change vector " . $actual . ", but Delete was called with change vector '" . $expected . "'",
                    actual: $actual,
                    expected: $expected
                );
            } finally {
                $session->close();
            }

            $this->assertStored($store, "Ahad Ha'am", "Hadera");
        } finally {
            $store->close();
        }
    }

    public function testShouldNotThrowWhenTrackedEntityDeletedByIdWithoutChangeVectorAndNotEditedInBackgroundSession(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::storeJerryAndEgor($store);

            $session = $store->openSession(self::options(OptimisticConcurrencyMode::writesAndReads()));
            try {
                $session->load(Employee::class, self::JERRY);
                $session->delete(self::JERRY);
                self::modifyEgorInSession($session);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertStored($store, "Mul HaHof Village", null, jerryExists: false);
        } finally {
            $store->close();
        }
    }

    public function testShouldThrowWhenTrackedEntityDeletedByIdWithWrongChangeVector(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::storeJerryAndEgor($store);

            $session = $store->openSession(self::options(OptimisticConcurrencyMode::writesAndReads()));
            try {
                $jerry = $session->load(Employee::class, self::JERRY);
                $actual = $session->advanced()->getChangeVectorFor($jerry);
                $session->delete(self::JERRY, "test");
                self::modifyEgorInSession($session);

                $this->assertConcurrencyViolation(
                    $session,
                    "Document " . self::JERRY . " has change vector " . $actual . ", but Delete was called with change vector 'test'",
                    actual: $actual,
                    expected: "test"
                );
            } finally {
                $session->close();
            }

            $this->assertStored($store, "Ahad Ha'am", null);
        } finally {
            $store->close();
        }
    }

    public function testShouldThrowWhenTrackedEntityDeletedByIdButThenWasEditedInBackgroundSession(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::storeJerryAndEgor($store);

            $session = $store->openSession(self::options(OptimisticConcurrencyMode::writesAndReads()));
            try {
                $jerry = $session->load(Employee::class, self::JERRY);
                $expected = $session->advanced()->getChangeVectorFor($jerry);
                $session->delete(self::JERRY);
                self::modifyEgorInSession($session);

                $actual = self::moveJerryToHadera($store);

                $this->assertConcurrencyViolation($session, "Document '" . self::JERRY . "' has been modified", actual: $actual, expected: $expected);
            } finally {
                $session->close();
            }

            $this->assertStored($store, "Ahad Ha'am", "Hadera");
        } finally {
            $store->close();
        }
    }

    public function testShouldThrowWhenTrackedEntityIncludedBySessionButThenWasEditedInBackgroundSession(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $address = self::address(city: "Harish", street: "Erets Rd");
                $session->store($address);
                $addressId = $session->advanced()->getDocumentId($address);
                $session->store(new Employee("Jerry", $address), self::JERRY);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession(self::options(OptimisticConcurrencyMode::writesAndReads()));
            try {
                $jerry = $session->include("address.id")->load(Employee::class, self::JERRY);
                $requests = $session->advanced()->getNumberOfRequests();
                $address = $session->load(Address::class, $jerry->getAddress()->getId());
                $this->assertEquals($requests, $session->advanced()->getNumberOfRequests());
                $expected = $session->advanced()->getChangeVectorFor($address);

                $background = $store->openSession();
                try {
                    $a = $background->load(Address::class, $addressId);
                    $a->setCity("Hadera");
                    $background->saveChanges();
                    $actual = $background->advanced()->getChangeVectorFor($a);
                } finally {
                    $background->close();
                }

                $this->assertConcurrencyViolation($session, "Document '" . $addressId . "' has been modified", $addressId, $actual, $expected);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testShouldThrowWhenMissingIncludedEntityWasAddedInBackgroundSession(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $address = self::address(city: "Harish");
                $address->setId("addresses/1-A");
                $session->store(new Employee("Jerry", $address), self::JERRY);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession(self::options(OptimisticConcurrencyMode::writesAndReads()));
            try {
                $session->include("address.id")->load(Employee::class, self::JERRY);
                $this->assertNull($session->load(Address::class, "addresses/1-A"));

                $background = $store->openSession();
                try {
                    $background->store(self::address(city: "Hadera"), "addresses/1-A");
                    $background->saveChanges();
                } finally {
                    $background->close();
                }

                $this->assertConcurrencyViolation($session, "Document 'addresses/1-A' has been modified", "addresses/1-A", expected: "");
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testShouldNotThrowWhenTrackedEntityEvictedFromSession(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::storeJerryAndEgor($store);

            $session = $store->openSession(self::options(OptimisticConcurrencyMode::writesAndReads()));
            try {
                $jerry = $session->load(Employee::class, self::JERRY);
                self::modifyEgorInSession($session);
                $session->advanced()->evict($jerry);

                self::moveJerryToHadera($store);

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertStored($store, "Mul HaHof Village", "Hadera");
        } finally {
            $store->close();
        }
    }

    public function testShouldNotThrowWhenEntityModifiedInBackgroundSessionButThenRefreshed(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::storeJerryAndEgor($store);

            $session = $store->openSession(self::options(OptimisticConcurrencyMode::writesAndReads()));
            try {
                $jerry = $session->load(Employee::class, self::JERRY);
                $session->load(Employee::class, self::EGOR);

                self::modifyInBackground($store, self::JERRY, function (Employee $e) {
                    $e->setAddress(self::address(city: "Tel Aviv"));
                });

                $session->advanced()->refresh($jerry);
                $this->assertEquals("Tel Aviv", $jerry->getAddress()->getCity());

                self::modifyEgorInSession($session);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertStored($store, "Mul HaHof Village", "Tel Aviv");
        } finally {
            $store->close();
        }
    }

    public function testShouldThrowWhenTrackedEntityLoadedButThenWasDeletedInBackgroundSession(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::storeJerryAndEgor($store);

            $session = $store->openSession(self::options(OptimisticConcurrencyMode::writesAndReads()));
            try {
                $jerry = $session->load(Employee::class, self::JERRY);
                $expected = $session->advanced()->getChangeVectorFor($jerry);

                $background = $store->openSession();
                try {
                    $background->delete(self::JERRY);
                    $background->saveChanges();
                } finally {
                    $background->close();
                }

                $this->assertConcurrencyViolation($session, "Document '" . self::JERRY . "' has been modified", actual: "", expected: $expected);
            } finally {
                $session->close();
            }

            $this->assertStored($store, "Ahad Ha'am", null, jerryExists: false);
        } finally {
            $store->close();
        }
    }

    public function testSessionOptionsShouldOverrideConventions(): void
    {
        $this->conventionsMode = OptimisticConcurrencyMode::writesAndReads();
        $store = $this->getDocumentStore();
        try {
            self::storeJerryAndEgor($store);

            $session = $store->openSession(self::options(OptimisticConcurrencyMode::none()));
            try {
                $session->load(Employee::class, self::JERRY);
                self::moveJerryToHadera($store);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertStored($store, "Ahad Ha'am", "Hadera");
        } finally {
            $store->close();
        }
    }

    public function testWritesAndReadsShouldStillDetectConcurrencyOnReadOnlyEntityWhenModifiedEntityIsExcludedFromTrackCommand(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::storeJerryAndEgor($store);

            $session = $store->openSession(self::options(OptimisticConcurrencyMode::writesAndReads()));
            try {
                $session->load(Employee::class, self::JERRY);
                $session->load(Employee::class, self::EGOR)->setAddress(self::address(street: "New Street"));

                self::moveJerryToHadera($store);

                $this->assertConcurrencyViolation($session, self::JERRY);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testWritesAndReadsShouldStillDetectConcurrencyOnModifiedEntityViaPutCommand(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::storeJerryAndEgor($store);

            $session = $store->openSession(self::options(OptimisticConcurrencyMode::writesAndReads()));
            try {
                $session->load(Employee::class, self::JERRY);
                $session->load(Employee::class, self::EGOR)->setAddress(self::address(street: "New Street"));

                self::modifyInBackground($store, self::EGOR, function (Employee $e) {
                    $e->setAddress(self::address(street: "Background Street"));
                });

                $this->assertConcurrencyViolation($session, self::EGOR, self::EGOR);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testWritesAndReadsModifiedEntityShouldBeExcludedFromBatchTrackChangesCommand(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new Employee("Jerry"), "employees/1-A");
                $session->store(new Employee("Egor"), "employees/2-A");
                $session->store(new Employee("Dana"), "employees/3-A");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession(self::options(OptimisticConcurrencyMode::writesAndReads()));
            try {
                $session->load(Employee::class, ["employees/1-A", "employees/2-A", "employees/3-A"]);
                $session->load(Employee::class, "employees/2-A")->setFirstName("Egor Modified");

                $data = $session->prepareForSaveChanges();

                $this->assertEquals(["employees/2-a"], array_keys($data->getIdsAlreadyCheckedForConcurrency()));
                $this->assertEquals(["employees/1-A", "employees/3-A"], self::trackedIdsSentToServer($data));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testWritesAndReadsDeferredDeleteByIdIsStillCheckedByBatchTrackChangesCommand(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::storeJerryAndEgor($store);

            $session = $store->openSession(self::options(OptimisticConcurrencyMode::writesAndReads()));
            try {
                $session->load(Employee::class, [self::JERRY, self::EGOR]);
                $session->delete(self::EGOR);

                $data = $session->prepareForSaveChanges();

                $this->assertEmpty($data->getIdsAlreadyCheckedForConcurrency());
                $this->assertEquals([self::JERRY, self::EGOR], self::trackedIdsSentToServer($data));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testWritesFromConventionsShouldBeInheritedAndNotTrackEntities(): void
    {
        $this->conventionsMode = OptimisticConcurrencyMode::writes();
        $store = $this->getDocumentStore();
        try {
            self::storeJerryAndEgor($store);

            $session = $store->openSession();
            try {
                $this->assertTrue($session->advanced()->getOptimisticConcurrencyMode()->isWrites());

                $jerry = $session->load(Employee::class, self::JERRY);
                $this->assertFalse($session->getTrackedEntitiesHolder()->contains(self::JERRY));

                $jerry->setFirstName("Modified");
                self::modifyInBackground($store, self::JERRY, function (Employee $e) {
                    $e->setFirstName("Background");
                });

                $this->assertConcurrencyViolation($session, self::JERRY);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testWritesAndReadsConcurrencyCheckModeDisabledShouldStillBeTracked(): void
    {
        $store = $this->getDocumentStore();
        try {
            self::storeJerryAndEgor($store);

            $session = $store->openSession(self::options(OptimisticConcurrencyMode::writesAndReads()));
            try {
                $session->load(Employee::class, self::JERRY);
                $session->store(new Employee("NewEmployee"), "employees/3-A");

                self::modifyInBackground($store, self::JERRY, function (Employee $e) {
                    $e->setFirstName("Background");
                });

                $this->assertConcurrencyViolation($session, self::JERRY);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
