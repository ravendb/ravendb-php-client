<?php

namespace tests\RavenDB\Test\Client\Subscriptions;

use Closure;
use RavenDB\Documents\DocumentStore;
use RavenDB\Documents\Subscriptions\SubscriptionBatch;
use RavenDB\Documents\Subscriptions\SubscriptionCreationOptions;
use RavenDB\Documents\Subscriptions\SubscriptionOpeningStrategy;
use RavenDB\Documents\Subscriptions\SubscriptionWorker;
use RavenDB\Documents\Subscriptions\SubscriptionWorkerOptions;
use RavenDB\Documents\Subscriptions\SubscriptionWorkerState;
use RavenDB\Documents\Subscriptions\SubscriptionWorkerStatus;
use RavenDB\Exceptions\Documents\Subscriptions\SubscriberErrorException;
use RavenDB\Exceptions\Documents\Subscriptions\SubscriptionClosedException;
use RavenDB\Exceptions\Documents\Subscriptions\SubscriptionDoesNotExistException;
use RavenDB\Exceptions\Documents\Subscriptions\SubscriptionInUseException;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\ServerWide\Tcp\TcpJsonStream;
use RavenDB\Type\Duration;
use RuntimeException;
use tests\RavenDB\Infrastructure\Entity\Company;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class SubscriptionWorkerTest extends RemoteTestBase
{
    private static function workerOptions(string $subscriptionName): SubscriptionWorkerOptions
    {
        $options = new SubscriptionWorkerOptions($subscriptionName);
        $options->setCloseWhenNoDocsLeft(true);
        $options->setTimeToWaitBeforeConnectionRetry(Duration::ofMillis(100));
        $options->setMaxErroneousPeriod(Duration::ofSeconds(5));
        return $options;
    }

    private function runUntilNoDocsLeft(SubscriptionWorker $worker, Closure $processDocuments): void
    {
        try {
            $worker->run($processDocuments);
            $this->fail("Expected the subscription to be closed when no documents are left");
        } catch (SubscriptionClosedException $e) {
            $this->assertTrue($e->isNoDocsLeft());
        }
    }

    private function countRedeliveredDocuments(DocumentStore $store, string $subscriptionName): int
    {
        $count = 0;
        $options = self::workerOptions($subscriptionName);
        $options->setStrategy(SubscriptionOpeningStrategy::waitForFree());
        $worker = $store->subscriptions()->getSubscriptionWorker($options);
        $this->runUntilNoDocsLeft($worker, function (SubscriptionBatch $batch) use (&$count) {
            $count += $batch->getNumberOfItemsInBatch();
        });
        return $count;
    }

    private static function storeUsers(DocumentStore $store, int $count, string $namePrefix = "user"): void
    {
        $session = $store->openSession();
        try {
            for ($i = 0; $i < $count; $i++) {
                $user = new User();
                $user->setName($namePrefix . $i);
                $session->store($user);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    public function testShouldStreamAllDocumentsAfterSubscriptionCreation(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            self::storeUsers($store, 3);

            $id = $store->subscriptions()->create(User::class);
            $worker = $store->subscriptions()->getSubscriptionWorker(self::workerOptions($id), User::class);

            $names = [];
            $this->runUntilNoDocsLeft($worker, function (SubscriptionBatch $batch) use (&$names) {
                foreach ($batch->getItems() as $item) {
                    $this->assertInstanceOf(User::class, $item->getResult());
                    $this->assertEquals($item->getId(), $item->getResult()->getId());
                    $names[] = $item->getResult()->getName();
                }
            });

            sort($names);
            $this->assertEquals(["user0", "user1", "user2"], $names);
            $this->assertTrue($worker->getStatus()->getState()->isFaulted());
        } finally {
            $store->close();
        }
    }

    public function testShouldSendAllNewAndModifiedDocs(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            $id = $store->subscriptions()->create(User::class);

            self::storeUsers($store, 1, "James");

            $worker = $store->subscriptions()->getSubscriptionWorker(self::workerOptions($id));
            $names = [];
            $this->runUntilNoDocsLeft($worker, function (SubscriptionBatch $batch) use (&$names) {
                foreach ($batch->getItems() as $item) {
                    $names[] = $item->getResult()['name'];
                }
            });
            $this->assertEquals(["James0"], $names);

            $session = $store->openSession();
            try {
                $user = $session->load(User::class, "users/1-A");
                $user->setName("Adam");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $options = self::workerOptions($id);
            $options->setStrategy(SubscriptionOpeningStrategy::waitForFree());
            $worker = $store->subscriptions()->getSubscriptionWorker($options);
            $names = [];
            $this->runUntilNoDocsLeft($worker, function (SubscriptionBatch $batch) use (&$names) {
                foreach ($batch->getItems() as $item) {
                    $names[] = $item->getResult()['name'];
                }
            });
            $this->assertEquals(["Adam"], $names);
        } finally {
            $store->close();
        }
    }

    public function testShouldRespectMaxDocCountInBatch(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            self::storeUsers($store, 100);

            $id = $store->subscriptions()->create(User::class);
            $options = self::workerOptions($id);
            $options->setMaxDocsPerBatch(25);
            $worker = $store->subscriptions()->getSubscriptionWorker($options);

            $totalItems = 0;
            $batchSizes = [];
            $this->runUntilNoDocsLeft($worker, function (SubscriptionBatch $batch) use (&$totalItems, &$batchSizes) {
                $totalItems += $batch->getNumberOfItemsInBatch();
                $batchSizes[] = $batch->getNumberOfItemsInBatch();
            });

            $this->assertEquals(100, $totalItems);
            $this->assertLessThanOrEqual(25, max($batchSizes));
        } finally {
            $store->close();
        }
    }

    public function testShouldRespectCollectionCriteria(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            $session = $store->openSession();
            try {
                for ($i = 0; $i < 10; $i++) {
                    $company = new Company();
                    $company->setName("company" . $i);
                    $session->store($company);

                    $user = new User();
                    $user->setName("user" . $i);
                    $session->store($user);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $id = $store->subscriptions()->create(User::class);
            $worker = $store->subscriptions()->getSubscriptionWorker(self::workerOptions($id), User::class);

            $ids = [];
            $this->runUntilNoDocsLeft($worker, function (SubscriptionBatch $batch) use (&$ids) {
                foreach ($batch->getItems() as $item) {
                    $ids[] = $item->getId();
                }
            });

            $this->assertCount(10, $ids);
            foreach ($ids as $id) {
                $this->assertStringStartsWith("users/", $id);
            }
        } finally {
            $store->close();
        }
    }

    public function testShouldThrowWhenOpeningNoExistingSubscription(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            $worker = $store->subscriptions()->getSubscriptionWorker(self::workerOptions("1"));

            $this->expectException(SubscriptionDoesNotExistException::class);
            $worker->run(fn() => null);
        } finally {
            $store->close();
        }
    }

    public function testShouldThrowOnAttemptToOpenAlreadyOpenedSubscription(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            self::storeUsers($store, 1);
            $id = $store->subscriptions()->create(User::class);

            $worker = $store->subscriptions()->getSubscriptionWorker(self::workerOptions($id));

            $secondWorkerError = null;
            $worker->run(function (SubscriptionBatch $batch) use ($store, $id, $worker, &$secondWorkerError) {
                $options = self::workerOptions($id);
                $options->setStrategy(SubscriptionOpeningStrategy::openIfFree());
                $secondWorker = $store->subscriptions()->getSubscriptionWorker($options);
                try {
                    $secondWorker->run(fn() => null);
                } catch (SubscriptionInUseException $e) {
                    $secondWorkerError = $e;
                }
                $worker->close();
            });

            $this->assertInstanceOf(SubscriptionInUseException::class, $secondWorkerError);
            $this->assertTrue($worker->getStatus()->getState()->isStopped());
        } finally {
            $store->close();
        }
    }

    public function testShouldStopPullingDocsAndCloseSubscriptionOnSubscriberErrorByDefault(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            self::storeUsers($store, 1);
            $id = $store->subscriptions()->create(User::class);

            $worker = $store->subscriptions()->getSubscriptionWorker(self::workerOptions($id));

            try {
                $worker->run(fn() => throw new RuntimeException("Fake exception"));
                $this->fail("Expected the subscriber error to stop the worker");
            } catch (SubscriberErrorException $e) {
                $this->assertInstanceOf(RuntimeException::class, $e->getPrevious());
            }

            $this->assertTrue($worker->getStatus()->getState()->isFaulted());

            $this->assertEquals(1, $this->countRedeliveredDocuments($store, $id));
        } finally {
            $store->close();
        }
    }

    public function testCanSetToIgnoreSubscriberErrors(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            self::storeUsers($store, 2);
            $id = $store->subscriptions()->create(User::class);

            $options = self::workerOptions($id);
            $options->setIgnoreSubscriberErrors(true);
            $worker = $store->subscriptions()->getSubscriptionWorker($options);

            $processed = 0;
            $this->runUntilNoDocsLeft($worker, function (SubscriptionBatch $batch) use (&$processed) {
                $processed += $batch->getNumberOfItemsInBatch();
                throw new RuntimeException("Fake exception");
            });

            $this->assertEquals(2, $processed);
            $state = $store->subscriptions()->getSubscriptionState($id);
            $this->assertNotNull($state->getChangeVectorForNextBatchStartingPoint());
        } finally {
            $store->close();
        }
    }

    public function testCloseInsideBatchStopsWorkerWithoutAcknowledging(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            self::storeUsers($store, 3);
            $id = $store->subscriptions()->create(User::class);

            $worker = $store->subscriptions()->getSubscriptionWorker(self::workerOptions($id));

            $batches = 0;
            $worker->run(function (SubscriptionBatch $batch) use ($worker, &$batches) {
                $batches++;
                $worker->close();
            });

            $this->assertEquals(1, $batches);
            $this->assertTrue($worker->getStatus()->getState()->isStopped());

            $this->assertEquals(3, $this->countRedeliveredDocuments($store, $id));

            $this->expectException(\RavenDB\Exceptions\IllegalStateException::class);
            $worker->run(fn() => null);
        } finally {
            $store->close();
        }
    }

    public function testAfterAcknowledgmentAndStateChanges(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            self::storeUsers($store, 2);
            $id = $store->subscriptions()->create(User::class);

            $worker = $store->subscriptions()->getSubscriptionWorker(self::workerOptions($id));

            $states = [];
            $worker->addOnStateChanged(function (SubscriptionWorker $sender, SubscriptionWorkerStatus $status) use (&$states) {
                $states[] = $status->getState()->getValue();
            });

            $established = 0;
            $worker->addOnEstablishedSubscriptionConnection(function () use (&$established) {
                $established++;
            });

            $acknowledged = [];
            $worker->addAfterAcknowledgmentListener(function (SubscriptionBatch $batch) use ($worker, &$acknowledged) {
                foreach ($batch->getItems() as $item) {
                    $acknowledged[] = $item->getId();
                }
                $worker->close();
            });

            $worker->run(fn() => null);

            $this->assertEquals(1, $established);
            sort($acknowledged);
            $this->assertEquals(["users/1-A", "users/2-A"], $acknowledged);
            $this->assertEquals(
                [
                    SubscriptionWorkerState::connecting()->getValue(),
                    SubscriptionWorkerState::waitingForDocuments()->getValue(),
                    SubscriptionWorkerState::processing()->getValue(),
                    SubscriptionWorkerState::waitingForDocuments()->getValue(),
                    SubscriptionWorkerState::stopped()->getValue(),
                ],
                $states
            );

            $state = $store->subscriptions()->getSubscriptionState($id);
            $this->assertNotNull($state->getChangeVectorForNextBatchStartingPoint());
        } finally {
            $store->close();
        }
    }

    public function testCanOpenSessionInBatchWithIncludes(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            $session = $store->openSession();
            try {
                $company = new Company();
                $company->setId("companies/1");
                $company->setName("Hibernating Rhinos");
                $session->store($company);

                $user = new User();
                $user->setName("John");
                $user->setAddressId("companies/1");
                $session->store($user, "users/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $creationOptions = new SubscriptionCreationOptions();
            $creationOptions->setQuery("from Users include addressId");
            $id = $store->subscriptions()->create($creationOptions);

            $worker = $store->subscriptions()->getSubscriptionWorker(self::workerOptions($id), User::class);

            $requestsAfterLoad = null;
            $loadedName = null;
            $this->runUntilNoDocsLeft($worker, function (SubscriptionBatch $batch) use (&$requestsAfterLoad, &$loadedName) {
                $session = $batch->openSession();
                try {
                    foreach ($batch->getItems() as $item) {
                        /** @var User $user */
                        $user = $item->getResult();
                        $sameUser = $session->load(User::class, $item->getId());
                        $this->assertSame($user, $sameUser);

                        $company = $session->load(Company::class, $user->getAddressId());
                        $loadedName = $company->getName();
                    }
                    $requestsAfterLoad = $session->advanced()->getNumberOfRequests();

                    $user->setName("Changed");
                    $session->saveChanges();
                } finally {
                    $session->close();
                }
            });

            $this->assertEquals(0, $requestsAfterLoad);
            $this->assertEquals("Hibernating Rhinos", $loadedName);

            $session = $store->openSession();
            try {
                $this->assertEquals("Changed", $session->load(User::class, "users/1")->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testReconnectsAfterUnexpectedError(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            self::storeUsers($store, 2);
            $id = $store->subscriptions()->create(User::class);

            $options = self::workerOptions($id);
            $options->setStrategy(SubscriptionOpeningStrategy::waitForFree());
            $worker = $store->subscriptions()->getSubscriptionWorker($options);

            $thrown = false;
            $worker->addAfterAcknowledgmentListener(function () use (&$thrown) {
                if (!$thrown) {
                    $thrown = true;
                    throw new RuntimeException("Fake connection error");
                }
            });

            $unexpectedErrors = [];
            $worker->addOnUnexpectedSubscriptionError(function ($e) use (&$unexpectedErrors) {
                $unexpectedErrors[] = $e;
            });

            $retries = 0;
            $worker->addOnSubscriptionConnectionRetry(function () use (&$retries) {
                $retries++;
            });

            $established = 0;
            $worker->addOnEstablishedSubscriptionConnection(function () use (&$established) {
                $established++;
            });

            $retryingSeen = false;
            $worker->addOnStateChanged(function (SubscriptionWorker $sender, SubscriptionWorkerStatus $status) use (&$retryingSeen) {
                if ($status->getState()->isRetrying()) {
                    $retryingSeen = true;
                    $this->assertNotNull($status->getFailingSinceUtc());
                }
            });

            $processed = 0;
            $this->runUntilNoDocsLeft($worker, function (SubscriptionBatch $batch) use (&$processed) {
                $processed += $batch->getNumberOfItemsInBatch();
            });

            $this->assertEquals(2, $processed);
            $this->assertCount(1, $unexpectedErrors);
            $this->assertInstanceOf(RuntimeException::class, $unexpectedErrors[0]);
            $this->assertEquals(1, $retries);
            $this->assertEquals(2, $established);
            $this->assertTrue($retryingSeen);

            $store->subscriptions()->close();
            $this->assertTrue($worker->getStatus()->getState()->isFaulted());
        } finally {
            $store->close();
        }
    }

    public function testCanDropSubscriptionWorker(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            self::storeUsers($store, 1);
            $id = $store->subscriptions()->create(User::class);

            $worker = $store->subscriptions()->getSubscriptionWorker(self::workerOptions($id));

            $worker->addOnEstablishedSubscriptionConnection(function () use ($store, $worker) {
                $store->subscriptions()->dropSubscriptionWorker($worker);
            });

            try {
                $worker->run(fn() => null);
                $this->fail("Expected the dropped worker to stop");
            } catch (SubscriptionClosedException $e) {
                $this->assertFalse($e->isCanReconnect());
            }
        } finally {
            $store->close();
        }
    }

    public function testConnectionStreamTimeoutMustBeAtLeast15Seconds(): void
    {
        $options = new SubscriptionWorkerOptions("name");

        $this->expectException(IllegalArgumentException::class);
        $options->setConnectionStreamTimeout(Duration::ofSeconds(14));
    }

    public function testWorkerOptionsAreSerializedWithServerNames(): void
    {
        $options = new SubscriptionWorkerOptions("name");
        $options->setStrategy(SubscriptionOpeningStrategy::waitForFree());

        $json = $options->toJson();

        $this->assertEquals("name", $json['SubscriptionName']);
        $this->assertEquals("WaitForFree", $json['Strategy']);
        $this->assertEquals("00:00:05", $json['TimeToWaitBeforeConnectionRetry']);
        $this->assertEquals("00:00:30", $json['ConnectionStreamTimeout']);
        $this->assertEquals("00:05:00", $json['MaxErroneousPeriod']);
        $this->assertEquals(4096, $json['MaxDocsPerBatch']);
        $this->assertEquals($options->getWorkerId(), $json['WorkerId']);
    }

    public function testCanStreamDocumentsOverSecuredConnection(): void
    {
        $store = $this->getSecuredDocumentStore("subscriptions");
        try {
            self::storeUsers($store, 2);
            $id = $store->subscriptions()->create(User::class);

            $worker = $store->subscriptions()->getSubscriptionWorker(self::workerOptions($id), User::class);
            $count = 0;
            $this->runUntilNoDocsLeft($worker, function (SubscriptionBatch $batch) use (&$count) {
                $count += $batch->getNumberOfItemsInBatch();
            });

            $this->assertEquals(2, $count);
        } finally {
            $store->close();
        }
    }

    public function testTcpJsonStreamSplitsConcatenatedObjectsAcrossChunks(): void
    {
        $stream = new TcpJsonStream(fopen("php://memory", "r+"), "tcp://test");

        $data = '{"Type":"Data","Data":{"name":"a}\\"{"}}';
        $stream->append("\r\n" . $data);
        $stream->append("\r\n" . '{"Type":');
        $this->assertEquals($data, $stream->tryExtractObject());
        $this->assertNull($stream->tryExtractObject());

        $stream->append('"EndOfBatch"}' . "\r\n");
        $this->assertEquals('{"Type":"EndOfBatch"}', $stream->tryExtractObject());
        $this->assertNull($stream->tryExtractObject());
    }
}
