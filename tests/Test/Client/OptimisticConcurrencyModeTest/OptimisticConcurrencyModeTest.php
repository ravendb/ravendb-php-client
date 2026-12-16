<?php

namespace tests\RavenDB\Test\Client\OptimisticConcurrencyModeTest;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\DocumentStore;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Session\DocumentSessionInterface;
use RavenDB\Documents\Session\OptimisticConcurrencyMode;
use RavenDB\Documents\Session\SessionOptions;
use RavenDB\Documents\Session\TransactionMode;
use RavenDB\Exceptions\ConcurrencyException;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Exceptions\IllegalStateException;
use tests\RavenDB\Infrastructure\TestRunGuard;
use tests\RavenDB\RemoteTestBase;
use Throwable;

class OptimisticConcurrencyModeTest extends RemoteTestBase
{
    private ?OptimisticConcurrencyMode $conventionsMode = null;

    protected function customizeStore(DocumentStore &$store): void
    {
        if ($this->conventionsMode !== null) {
            $store->getConventions()->setOptimisticConcurrencyMode($this->conventionsMode);
        }
    }

    private static function sessionOptions(?OptimisticConcurrencyMode $mode = null, bool $noTracking = false, ?TransactionMode $transactionMode = null): SessionOptions
    {
        $options = new SessionOptions();
        if ($transactionMode !== null) {
            $options->setTransactionMode($transactionMode);
        }
        $options->setNoTracking($noTracking);
        $options->setOptimisticConcurrencyMode($mode);
        return $options;
    }

    private function assertThrowsWithMessage(string $exceptionClass, string $messagePart, callable $action): Throwable
    {
        try {
            $action();
        } catch (Throwable $e) {
            $this->assertInstanceOf($exceptionClass, $e);
            $this->assertStringContainsString($messagePart, $e->getMessage());
            return $e;
        }
        $this->fail("Expected " . $exceptionClass);
    }

    public function testNoTrackingCanBeSetMultipleTimes(): void
    {
        $options = new SessionOptions();

        $options->setNoTracking(true);
        $this->assertTrue($options->isNoTracking());

        $options->setNoTracking(false);
        $this->assertFalse($options->isNoTracking());

        $options->setNoTracking(true);
        $this->assertTrue($options->isNoTracking());
    }

    public function testUseOptimisticConcurrencyAfterOptimisticConcurrencyModeShouldThrow(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession(self::sessionOptions(OptimisticConcurrencyMode::writesAndReads()));
            try {
                $session->advanced()->setOptimisticConcurrencyMode(OptimisticConcurrencyMode::writes());

                $this->assertThrowsWithMessage(IllegalStateException::class, "UseOptimisticConcurrency", function () use ($session) {
                    $session->advanced()->setUseOptimisticConcurrency(true);
                });
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testOptimisticConcurrencyModeAfterUseOptimisticConcurrencyShouldThrow(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->advanced()->setUseOptimisticConcurrency(true);

                $this->assertThrowsWithMessage(IllegalStateException::class, "OptimisticConcurrencyMode", function () use ($session) {
                    $session->advanced()->setOptimisticConcurrencyMode(OptimisticConcurrencyMode::writesAndReads());
                });
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testOptimisticConcurrencyModeWritesWithClusterWideShouldThrow(): void
    {
        $this->assertModeRejectedWithClusterWide(OptimisticConcurrencyMode::writes());
    }

    public function testOptimisticConcurrencyModeWritesAndReadsWithClusterWideShouldThrow(): void
    {
        $this->assertModeRejectedWithClusterWide(OptimisticConcurrencyMode::writesAndReads());
    }

    private function assertModeRejectedWithClusterWide(OptimisticConcurrencyMode $mode): void
    {
        $this->assertThrowsWithMessage(IllegalStateException::class, "OptimisticConcurrencyMode", function () use ($mode) {
            $options = new SessionOptions();
            $options->setTransactionMode(TransactionMode::clusterWide());
            $options->setOptimisticConcurrencyMode($mode);
        });

        $this->assertThrowsWithMessage(IllegalStateException::class, "OptimisticConcurrencyMode", function () use ($mode) {
            $options = new SessionOptions();
            $options->setOptimisticConcurrencyMode($mode);
            $options->setTransactionMode(TransactionMode::clusterWide());
        });
    }

    public function testOptimisticConcurrencyModeNoneWithClusterWideShouldNotThrow(): void
    {
        $options = new SessionOptions();
        $options->setTransactionMode(TransactionMode::clusterWide());
        $options->setOptimisticConcurrencyMode(OptimisticConcurrencyMode::none());

        $options = new SessionOptions();
        $options->setOptimisticConcurrencyMode(OptimisticConcurrencyMode::none());
        $options->setTransactionMode(TransactionMode::clusterWide());

        $this->assertTrue($options->getOptimisticConcurrencyMode()->isNone());
    }

    public function testOptimisticConcurrencyModeWithSingleNodeShouldNotThrow(): void
    {
        $options = new SessionOptions();
        $options->setTransactionMode(TransactionMode::singleNode());
        $options->setOptimisticConcurrencyMode(OptimisticConcurrencyMode::writesAndReads());

        $options = new SessionOptions();
        $options->setOptimisticConcurrencyMode(OptimisticConcurrencyMode::writesAndReads());
        $options->setTransactionMode(TransactionMode::singleNode());

        $this->assertTrue($options->getOptimisticConcurrencyMode()->isWritesAndReads());
    }

    public function testUseOptimisticConcurrencyMapsCorrectly(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $advanced = $session->advanced();

                $this->assertTrue($advanced->getOptimisticConcurrencyMode()->isNone());

                $advanced->setUseOptimisticConcurrency(true);
                $this->assertTrue($advanced->getOptimisticConcurrencyMode()->isWrites());

                $advanced->setUseOptimisticConcurrency(false);
                $this->assertTrue($advanced->getOptimisticConcurrencyMode()->isNone());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testOptimisticConcurrencyModeWritesWithNoTrackingShouldThrow(): void
    {
        $this->assertModeRejectedWithNoTracking(OptimisticConcurrencyMode::writes());
    }

    public function testOptimisticConcurrencyModeWritesAndReadsWithNoTrackingShouldThrow(): void
    {
        $this->assertModeRejectedWithNoTracking(OptimisticConcurrencyMode::writesAndReads());
    }

    private function assertModeRejectedWithNoTracking(OptimisticConcurrencyMode $mode): void
    {
        $this->assertThrowsWithMessage(IllegalStateException::class, "OptimisticConcurrencyMode", function () use ($mode) {
            $options = new SessionOptions();
            $options->setNoTracking(true);
            $options->setOptimisticConcurrencyMode($mode);
        });

        $this->assertThrowsWithMessage(IllegalStateException::class, "OptimisticConcurrencyMode", function () use ($mode) {
            $options = new SessionOptions();
            $options->setOptimisticConcurrencyMode($mode);
            $options->setNoTracking(true);
        });
    }

    public function testOptimisticConcurrencyModeNoneWithNoTrackingShouldNotThrow(): void
    {
        $options = new SessionOptions();
        $options->setNoTracking(true);
        $options->setOptimisticConcurrencyMode(OptimisticConcurrencyMode::none());

        $options = new SessionOptions();
        $options->setOptimisticConcurrencyMode(OptimisticConcurrencyMode::none());
        $options->setNoTracking(true);

        $this->assertTrue($options->isNoTracking());
    }

    public function testNoTrackingWithOptimisticConcurrencyModeFromConventionsShouldThrow(): void
    {
        $this->assertNoTrackingRejectedWithConventionsMode(OptimisticConcurrencyMode::writesAndReads());
    }

    public function testNoTrackingWithOptimisticConcurrencyModeWritesFromConventionsShouldThrow(): void
    {
        $this->assertNoTrackingRejectedWithConventionsMode(OptimisticConcurrencyMode::writes());
    }

    private function assertNoTrackingRejectedWithConventionsMode(OptimisticConcurrencyMode $mode): void
    {
        $this->conventionsMode = $mode;
        $store = $this->getDocumentStore();
        try {
            $this->assertThrowsWithMessage(IllegalStateException::class, "OptimisticConcurrencyMode", function () use ($store) {
                $store->openSession(self::sessionOptions(noTracking: true));
            });
        } finally {
            $store->close();
        }
    }

    public function testCanConfigureOptimisticConcurrencyModeForSessions(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession(self::sessionOptions(noTracking: false));
            try {
                $this->assertFalse($session->noTracking);
            } finally {
                $session->close();
            }

            $session = $store->openSession(self::sessionOptions(noTracking: true));
            try {
                $this->assertTrue($session->noTracking);
            } finally {
                $session->close();
            }

            foreach ([OptimisticConcurrencyMode::writesAndReads(), OptimisticConcurrencyMode::writes(), OptimisticConcurrencyMode::none()] as $mode) {
                $session = $store->openSession(self::sessionOptions($mode));
                try {
                    $this->assertEquals($mode, $session->advanced()->getOptimisticConcurrencyMode());
                } finally {
                    $session->close();
                }
            }
        } finally {
            $store->close();
        }
    }

    public function testUseOptimisticConcurrencyAfterSessionOptionsOptimisticConcurrencyModeShouldThrow(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession(self::sessionOptions(OptimisticConcurrencyMode::writesAndReads()));
            try {
                $this->assertThrowsWithMessage(IllegalStateException::class, "UseOptimisticConcurrency", function () use ($session) {
                    $session->advanced()->setUseOptimisticConcurrency(true);
                });
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testUseOptimisticConcurrencyWhenInheritedFromConventionsShouldNotThrow(): void
    {
        $this->conventionsMode = OptimisticConcurrencyMode::writes();
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->advanced()->setUseOptimisticConcurrency(false);
                $this->assertTrue($session->advanced()->getOptimisticConcurrencyMode()->isNone());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testConventionsUseOptimisticConcurrencyLossyRoundTrip(): void
    {
        $conventions = new DocumentConventions();

        $conventions->setOptimisticConcurrencyMode(OptimisticConcurrencyMode::writesAndReads());
        $this->assertTrue($conventions->getOptimisticConcurrencyMode()->isWritesAndReads());
    }

    public function testConventionsMutualExclusionOptimisticConcurrencyModeThenUseOptimisticConcurrencyShouldThrow(): void
    {
        $conventions = new DocumentConventions();
        $conventions->setOptimisticConcurrencyMode(OptimisticConcurrencyMode::writesAndReads());

        $this->assertThrowsWithMessage(IllegalStateException::class, "UseOptimisticConcurrency", function () use ($conventions) {
            $conventions->setUseOptimisticConcurrency(true);
        });
    }

    public function testConventionsMutualExclusionUseOptimisticConcurrencyThenOptimisticConcurrencyModeShouldThrow(): void
    {
        $conventions = new DocumentConventions();
        $conventions->setUseOptimisticConcurrency(true);

        $this->assertThrowsWithMessage(IllegalStateException::class, "OptimisticConcurrencyMode", function () use ($conventions) {
            $conventions->setOptimisticConcurrencyMode(OptimisticConcurrencyMode::writes());
        });
    }

    public function testRegisterForConcurrencyCheckWithEmptyIdShouldThrow(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach ([null, ""] as $id) {
                    $this->assertThrowsWithMessage(IllegalArgumentException::class, "Id", function () use ($session, $id) {
                        $session->advanced()->registerForConcurrencyCheck($id, "cv");
                    });
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function skipBelowServer72(RemoteTestBase $test): void
    {
        if (version_compare(TestRunGuard::getServerVersionAsString(), "7.2", "<")) {
            $test->markTestSkipped("BatchTrackChanges requires RavenDB 7.2 or later.");
        }
    }

    private static function storeDocs(DocumentStoreInterface $store, array $namesById): void
    {
        $session = $store->openSession();
        try {
            foreach ($namesById as $id => $name) {
                $session->store(new SimpleDoc($name), $id);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private static function getChangeVector(DocumentStoreInterface $store, string $id): ?string
    {
        $session = $store->openSession();
        try {
            return $session->advanced()->getChangeVectorFor($session->load(SimpleDoc::class, $id));
        } finally {
            $session->close();
        }
    }

    private static function renameInBackground(DocumentStoreInterface $store, string $id, string $name): void
    {
        $session = $store->openSession();
        try {
            $session->load(SimpleDoc::class, $id)->setName($name);
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private static function rename(DocumentSessionInterface $session, string $id, string $name): void
    {
        $session->load(SimpleDoc::class, $id)->setName($name);
    }

    private function assertName(DocumentStoreInterface $store, string $id, string $expectedName): void
    {
        $session = $store->openSession();
        try {
            $this->assertEquals($expectedName, $session->load(SimpleDoc::class, $id)->getName());
        } finally {
            $session->close();
        }
    }

    private function assertConcurrencyExceptionFor(DocumentSessionInterface $session, string $id): void
    {
        $e = $this->assertThrowsWithMessage(ConcurrencyException::class, $id, function () use ($session) {
            $session->saveChanges();
        });
        $this->assertEquals($id, $e->getId());
    }

    private function withSession(DocumentStoreInterface $store, ?SessionOptions $options, callable $action): void
    {
        $session = $store->openSession($options);
        try {
            $action($session);
        } finally {
            $session->close();
        }
    }

    public function testRegisterForConcurrencyCheckThrowsWhenRegisteredDocumentWasModified(): void
    {
        self::skipBelowServer72($this);
        $store = $this->getDocumentStore();
        try {
            self::storeDocs($store, ["docs/watched" => "Original", "docs/other" => "Other"]);
            $changeVector = self::getChangeVector($store, "docs/watched");
            self::renameInBackground($store, "docs/watched", "Changed");

            $this->withSession($store, null, function (DocumentSessionInterface $session) use ($changeVector) {
                self::rename($session, "docs/other", "Edited");
                $session->advanced()->registerForConcurrencyCheck("docs/watched", $changeVector);

                $this->assertConcurrencyExceptionFor($session, "docs/watched");
            });

            $this->assertName($store, "docs/other", "Other");
        } finally {
            $store->close();
        }
    }

    public function testRegisterForConcurrencyCheckSucceedsWhenRegisteredDocumentUnchanged(): void
    {
        self::skipBelowServer72($this);
        $store = $this->getDocumentStore();
        try {
            self::storeDocs($store, ["docs/watched" => "Original", "docs/other" => "Other"]);
            $changeVector = self::getChangeVector($store, "docs/watched");

            $this->withSession($store, null, function (DocumentSessionInterface $session) use ($changeVector) {
                self::rename($session, "docs/other", "Edited");
                $session->advanced()->registerForConcurrencyCheck("docs/watched", $changeVector);
                $session->saveChanges();
            });

            $this->assertName($store, "docs/other", "Edited");
        } finally {
            $store->close();
        }
    }

    public function testRegisterForConcurrencyCheckEmptyChangeVectorAssertsDocumentDoesNotExist(): void
    {
        self::skipBelowServer72($this);
        $store = $this->getDocumentStore();
        try {
            self::storeDocs($store, ["docs/other" => "Other"]);
            self::storeDocs($store, ["docs/watched" => "Now exists"]);

            $this->withSession($store, null, function (DocumentSessionInterface $session) {
                self::rename($session, "docs/other", "Edited");
                $session->advanced()->registerForConcurrencyCheck("docs/watched", "");

                $this->assertConcurrencyExceptionFor($session, "docs/watched");
            });
        } finally {
            $store->close();
        }
    }

    public function testRegisterForConcurrencyCheckEmptyChangeVectorSucceedsWhenDocumentStillAbsent(): void
    {
        self::skipBelowServer72($this);
        $store = $this->getDocumentStore();
        try {
            self::storeDocs($store, ["docs/other" => "Other"]);

            $this->withSession($store, null, function (DocumentSessionInterface $session) {
                self::rename($session, "docs/other", "Edited");
                $session->advanced()->registerForConcurrencyCheck("docs/missing", "");
                $session->saveChanges();
            });

            $this->assertName($store, "docs/other", "Edited");
        } finally {
            $store->close();
        }
    }

    public function testRegisterForConcurrencyCheckNullChangeVectorDisablesCheckForId(): void
    {
        self::skipBelowServer72($this);
        $store = $this->getDocumentStore();
        try {
            self::storeDocs($store, ["docs/watched" => "Original", "docs/other" => "Other"]);

            $this->withSession($store, self::sessionOptions(OptimisticConcurrencyMode::writesAndReads()), function (DocumentSessionInterface $session) use ($store) {
                $session->load(SimpleDoc::class, "docs/watched");
                self::rename($session, "docs/other", "Edited");

                self::renameInBackground($store, "docs/watched", "Changed");

                $session->advanced()->registerForConcurrencyCheck("docs/watched", null);
                $session->saveChanges();
            });

            $this->assertName($store, "docs/other", "Edited");
        } finally {
            $store->close();
        }
    }

    public function testRegisterForConcurrencyCheckIsConsumedByASuccessfulSaveChangesAfterModify(): void
    {
        self::skipBelowServer72($this);
        $store = $this->getDocumentStore();
        try {
            self::storeDocs($store, ["docs/watched" => "Original", "docs/other" => "Other"]);

            $this->withSession($store, null, function (DocumentSessionInterface $session) {
                $watched = $session->load(SimpleDoc::class, "docs/watched");
                $session->advanced()->registerForConcurrencyCheck("docs/watched", $session->advanced()->getChangeVectorFor($watched));

                $watched->setName("Changed");
                $session->saveChanges();

                self::rename($session, "docs/other", "Edited");
                $session->saveChanges();
            });

            $this->assertName($store, "docs/watched", "Changed");
            $this->assertName($store, "docs/other", "Edited");
        } finally {
            $store->close();
        }
    }

    public function testRegisterForConcurrencyCheckIsConsumedByASuccessfulSaveChangesAfterDelete(): void
    {
        self::skipBelowServer72($this);
        $store = $this->getDocumentStore();
        try {
            self::storeDocs($store, ["docs/watched" => "Original", "docs/other" => "Other"]);

            $this->withSession($store, null, function (DocumentSessionInterface $session) {
                $watched = $session->load(SimpleDoc::class, "docs/watched");
                $session->advanced()->registerForConcurrencyCheck("docs/watched", $session->advanced()->getChangeVectorFor($watched));

                $session->delete($watched);
                $session->saveChanges();

                self::rename($session, "docs/other", "Edited");
                $session->saveChanges();
            });

            $this->assertName($store, "docs/other", "Edited");
        } finally {
            $store->close();
        }
    }

    public function testRegisterForConcurrencyCheckIsKeptWhenSaveChangesFails(): void
    {
        self::skipBelowServer72($this);
        $store = $this->getDocumentStore();
        try {
            self::storeDocs($store, ["docs/watched" => "Original", "docs/other" => "Other"]);
            $staleChangeVector = self::getChangeVector($store, "docs/watched");
            self::renameInBackground($store, "docs/watched", "Changed");

            $this->withSession($store, null, function (DocumentSessionInterface $session) use ($staleChangeVector) {
                self::rename($session, "docs/other", "Edited");
                $session->advanced()->registerForConcurrencyCheck("docs/watched", $staleChangeVector);

                $this->assertConcurrencyExceptionFor($session, "docs/watched");
                $this->assertConcurrencyExceptionFor($session, "docs/watched");
            });
        } finally {
            $store->close();
        }
    }

    public function testRegisterForConcurrencyCheckExplicitChangeVectorIsNotOverwrittenByALaterLoad(): void
    {
        self::skipBelowServer72($this);
        $store = $this->getDocumentStore();
        try {
            self::storeDocs($store, ["docs/watched" => "Original", "docs/other" => "Other"]);
            $staleChangeVector = self::getChangeVector($store, "docs/watched");
            self::renameInBackground($store, "docs/watched", "Changed");

            $this->withSession($store, self::sessionOptions(OptimisticConcurrencyMode::writesAndReads()), function (DocumentSessionInterface $session) use ($staleChangeVector) {
                $session->advanced()->registerForConcurrencyCheck("docs/watched", $staleChangeVector);
                $session->load(SimpleDoc::class, "docs/watched");
                self::rename($session, "docs/other", "Edited");

                $this->assertConcurrencyExceptionFor($session, "docs/watched");
            });
        } finally {
            $store->close();
        }
    }

    public function testRegisterForConcurrencyCheckDisabledCheckSurvivesALaterLoad(): void
    {
        self::skipBelowServer72($this);
        $store = $this->getDocumentStore();
        try {
            self::storeDocs($store, ["docs/watched" => "Original", "docs/other" => "Other"]);

            $this->withSession($store, self::sessionOptions(OptimisticConcurrencyMode::writesAndReads()), function (DocumentSessionInterface $session) use ($store) {
                $session->advanced()->registerForConcurrencyCheck("docs/watched", null);
                $session->load(SimpleDoc::class, "docs/watched");

                self::renameInBackground($store, "docs/watched", "Changed");

                self::rename($session, "docs/other", "Edited");
                $session->saveChanges();
            });

            $this->assertName($store, "docs/other", "Edited");
        } finally {
            $store->close();
        }
    }

    public function testRegisterForConcurrencyCheckIsHonoredWhenDocumentIsAlsoWrittenWithItsOwnConcurrencyCheck(): void
    {
        self::skipBelowServer72($this);
        $store = $this->getDocumentStore();
        try {
            self::storeDocs($store, ["docs/watched" => "Original"]);
            $staleChangeVector = self::getChangeVector($store, "docs/watched");
            self::renameInBackground($store, "docs/watched", "Changed");

            $this->withSession($store, self::sessionOptions(OptimisticConcurrencyMode::writes()), function (DocumentSessionInterface $session) use ($staleChangeVector) {
                $watched = $session->load(SimpleDoc::class, "docs/watched");
                $session->advanced()->registerForConcurrencyCheck("docs/watched", $staleChangeVector);
                $watched->setName("Edited");

                $this->assertConcurrencyExceptionFor($session, "docs/watched");
            });
        } finally {
            $store->close();
        }
    }

    public function testRegisterForConcurrencyCheckUpdatesSessionStateOfDocumentsWrittenInTheSameBatch(): void
    {
        self::skipBelowServer72($this);
        $store = $this->getDocumentStore();
        try {
            self::storeDocs($store, ["docs/watched" => "Original"]);
            $changeVector = self::getChangeVector($store, "docs/watched");

            $this->withSession($store, null, function (DocumentSessionInterface $session) use ($changeVector) {
                $created = new SimpleDoc("Created");
                $session->store($created, "docs/created");
                $session->advanced()->registerForConcurrencyCheck("docs/watched", $changeVector);
                $session->saveChanges();

                $this->assertNotNull($session->advanced()->getChangeVectorFor($created));
            });
        } finally {
            $store->close();
        }
    }

    public function testRegisterForConcurrencyCheckLastRegistrationForAnIdWins(): void
    {
        self::skipBelowServer72($this);
        $store = $this->getDocumentStore();
        try {
            self::storeDocs($store, ["docs/watched" => "Original", "docs/other" => "Other"]);

            $this->withSession($store, null, function (DocumentSessionInterface $session) {
                $session->advanced()->registerForConcurrencyCheck("docs/watched", "A:1-aaaaaaaaaaaaaaaaaaaaaa");
                $session->advanced()->registerForConcurrencyCheck("docs/watched", null);

                self::rename($session, "docs/other", "Edited");
                $session->saveChanges();
            });

            $this->assertName($store, "docs/other", "Edited");
        } finally {
            $store->close();
        }
    }

    public function testRegisterForConcurrencyCheckIsClearedByAdvancedClear(): void
    {
        self::skipBelowServer72($this);
        $store = $this->getDocumentStore();
        try {
            self::storeDocs($store, ["docs/watched" => "Original", "docs/other" => "Other"]);
            $staleChangeVector = self::getChangeVector($store, "docs/watched");
            self::renameInBackground($store, "docs/watched", "Changed");

            $this->withSession($store, null, function (DocumentSessionInterface $session) use ($staleChangeVector) {
                $session->advanced()->registerForConcurrencyCheck("docs/watched", $staleChangeVector);
                $session->advanced()->clear();

                self::rename($session, "docs/other", "Edited");
                $session->saveChanges();
            });

            $this->assertName($store, "docs/other", "Edited");
        } finally {
            $store->close();
        }
    }

    public function testRegisterForConcurrencyCheckOnItsOwnSendsExactlyOneRequest(): void
    {
        self::skipBelowServer72($this);
        $store = $this->getDocumentStore();
        try {
            self::storeDocs($store, ["docs/watched" => "Original"]);
            $changeVector = self::getChangeVector($store, "docs/watched");

            $this->withSession($store, null, function (DocumentSessionInterface $session) use ($changeVector) {
                $session->advanced()->registerForConcurrencyCheck("docs/watched", $changeVector);
                $session->saveChanges();

                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());
            });
        } finally {
            $store->close();
        }
    }

    public function testRegisterForConcurrencyCheckDisabledOnlySendsNoRequest(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->withSession($store, null, function (DocumentSessionInterface $session) {
                $session->advanced()->registerForConcurrencyCheck("docs/watched", "A:1-aaaaaaaaaaaaaaaaaaaaaa");
                $session->advanced()->registerForConcurrencyCheck("docs/watched", null);

                $session->saveChanges();

                $this->assertEquals(0, $session->advanced()->getNumberOfRequests());
            });
        } finally {
            $store->close();
        }
    }

    public function testRegisterForConcurrencyCheckIsNotSupportedInANoTrackingSession(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->withSession($store, self::sessionOptions(noTracking: true), function (DocumentSessionInterface $session) {
                $session->advanced()->registerForConcurrencyCheck("docs/watched", "A:1-aaaaaaaaaaaaaaaaaaaaaa");

                $this->assertThrowsWithMessage(IllegalStateException::class, "tracking", function () use ($session) {
                    $session->saveChanges();
                });
            });
        } finally {
            $store->close();
        }
    }

    public function testRegisterForConcurrencyCheckIsNotSupportedInAClusterWideSession(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->withSession($store, self::sessionOptions(transactionMode: TransactionMode::clusterWide()), function (DocumentSessionInterface $session) {
                $session->advanced()->registerForConcurrencyCheck("docs/watched", "A:1-aaaaaaaaaaaaaaaaaaaaaa");

                $this->assertThrowsWithMessage(IllegalStateException::class, "registerForConcurrencyCheck", function () use ($session) {
                    $session->saveChanges();
                });
            });
        } finally {
            $store->close();
        }
    }
}
