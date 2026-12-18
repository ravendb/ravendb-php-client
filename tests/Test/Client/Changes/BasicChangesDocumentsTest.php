<?php

namespace tests\RavenDB\Test\Client\Changes;

use RavenDB\Type\Duration;
use tests\RavenDB\Infrastructure\Entity\Company;
use tests\RavenDB\Infrastructure\Entity\Order;
use tests\RavenDB\RemoteTestBase;

class BasicChangesDocumentsTest extends RemoteTestBase
{
    public function testCanSubscribeToSingleDocumentChanges(): void
    {
        $store = $this->getDocumentStore();
        try {
            $changes = $store->changes();
            try {
                $changes->ensureConnectedNow();

                $numberOfDocuments = 10;
                $count = 0;

                for ($i = 0; $i < $numberOfDocuments; $i++) {
                    $forDocument = $changes->forDocument("orders/" . $i);
                    $forDocument->subscribe(function () use (&$count) {
                        $count++;
                    });
                    $forDocument->ensureSubscribedNow();
                }

                for ($i = 0; $i < $numberOfDocuments; $i++) {
                    $session = $store->openSession();
                    try {
                        $session->store(new Order(), "orders/" . $i);
                        $session->saveChanges();
                    } finally {
                        $session->close();
                    }
                }

                $this->assertTrue(
                    $changes->processChanges(Duration::ofSeconds(60), function () use (&$count, $numberOfDocuments) {
                        return $count >= $numberOfDocuments;
                    }),
                    "Missed " . ($numberOfDocuments - $count) . " events."
                );
                $this->assertEquals($numberOfDocuments, $count);
            } finally {
                $changes->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanSubscribeToAllDocumentChanges(): void
    {
        $store = $this->getDocumentStore();
        try {
            $changes = $store->changes();
            try {
                $changes->ensureConnectedNow();

                $numberOfDocuments = 10;
                $count = 0;

                $forDocuments = $changes->forAllDocuments();
                $forDocuments->subscribe(function () use (&$count) {
                    $count++;
                });
                $forDocuments->ensureSubscribedNow();

                for ($i = 0; $i < $numberOfDocuments; $i++) {
                    $session = $store->openSession();
                    try {
                        $session->store(new Order(), "orders/" . $i);
                        $session->saveChanges();
                    } finally {
                        $session->close();
                    }
                }

                $this->assertTrue($changes->processChanges(Duration::ofSeconds(60), function () use (&$count, $numberOfDocuments) {
                    return $count >= $numberOfDocuments;
                }));
            } finally {
                $changes->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanSubscribeToCollectionDocumentChanges(): void
    {
        $store = $this->getDocumentStore();
        try {
            $changes = $store->changes();
            try {
                $changes->ensureConnectedNow();

                $numberOfDocuments = 10;
                $ids = [];

                $forDocuments = $changes->forDocumentsInCollection("Orders");
                $forDocuments->subscribe(function ($change) use (&$ids) {
                    $ids[] = $change->getId();
                });
                $forDocuments->ensureSubscribedNow();

                for ($i = 0; $i < $numberOfDocuments; $i++) {
                    $session = $store->openSession();
                    try {
                        $session->store(new Order(), "orders/" . $i);
                        $session->store(new Company(), "companies/" . $i);
                        $session->saveChanges();
                    } finally {
                        $session->close();
                    }
                }

                $this->assertTrue($changes->processChanges(Duration::ofSeconds(60), function () use (&$ids, $numberOfDocuments) {
                    return count($ids) >= $numberOfDocuments;
                }));
                foreach ($ids as $id) {
                    $this->assertStringStartsWith("orders/", $id);
                }
            } finally {
                $changes->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanSubscribeToCollectionDocumentChangesByEntityClass(): void
    {
        $store = $this->getDocumentStore();
        try {
            $changes = $store->changes();
            try {
                $ids = [];

                $forDocuments = $changes->forDocumentsInCollection(Order::class);
                $forDocuments->subscribe(function ($change) use (&$ids) {
                    $ids[] = $change->getId();
                });
                $forDocuments->ensureSubscribedNow();

                $session = $store->openSession();
                try {
                    $session->store(new Company(), "companies/1");
                    $session->store(new Order(), "orders/1");
                    $session->saveChanges();
                } finally {
                    $session->close();
                }

                $this->assertTrue($changes->processChanges(Duration::ofSeconds(15), function () use (&$ids) {
                    return count($ids) >= 1;
                }));
                $this->assertEquals(["orders/1"], $ids);
            } finally {
                $changes->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanSubscribeToPrefixDocumentChanges(): void
    {
        $store = $this->getDocumentStore();
        try {
            $changes = $store->changes();
            try {
                $changes->ensureConnectedNow();

                $numberOfDocuments = 12;
                $ids = [];

                $forDocuments = $changes->forDocumentsStartingWith("orders/1");
                $forDocuments->subscribe(function ($change) use (&$ids) {
                    $ids[] = $change->getId();
                });
                $forDocuments->ensureSubscribedNow();

                for ($i = 0; $i < $numberOfDocuments; $i++) {
                    $session = $store->openSession();
                    try {
                        $session->store(new Order(), "orders/" . $i);
                        $session->store(new Company(), "companies/" . $i);
                        $session->saveChanges();
                    } finally {
                        $session->close();
                    }
                }

                $this->assertTrue($changes->processChanges(Duration::ofSeconds(10), function () use (&$ids) {
                    return count($ids) >= 3;
                }));
                $this->assertEqualsCanonicalizing(["orders/1", "orders/10", "orders/11"], $ids);
            } finally {
                $changes->close();
            }
        } finally {
            $store->close();
        }
    }
}
