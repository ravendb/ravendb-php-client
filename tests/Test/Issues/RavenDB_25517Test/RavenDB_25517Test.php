<?php

namespace tests\RavenDB\Test\Issues\RavenDB_25517Test;

use DateTime;
use PHPUnit\Framework\Attributes\TestWith;
use RavenDB\Documents\Changes\DocumentChange;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Type\Duration;
use tests\RavenDB\RemoteTestBase;

class RavenDB_25517Test extends RemoteTestBase
{
    #[TestWith([true])]
    #[TestWith([false])]
    public function testSubscriberDoesntGetDisposedOnOtherSubscriberDispose(bool $same): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeTestDocument($store);

            $messagesV1 = [];
            $messagesV2 = [];

            $changes = $store->changes();
            $changes->ensureConnectedNow();

            $documentChanges1 = $changes->forDocument("Test/1-A");
            $documentChanges2 = $same ? $documentChanges1 : $changes->forDocument("Test/1-A");

            $subscriptionV1 = $documentChanges1->subscribe(function (DocumentChange $change) use (&$messagesV1, &$messagesV2) {
                if ($change->getType()->isDelete()) {
                    $messagesV2[] = "[V1] Change '" . $change->getType() . "' detected for document ID: " . $change->getId();
                    return;
                }
                $messagesV1[] = "[V1] Change '" . $change->getType() . "' detected for document ID: " . $change->getId();
            });
            $documentChanges2->subscribe(function (DocumentChange $change) use (&$messagesV2) {
                if ($change->getType()->isDelete()) {
                    $messagesV2[] = "[V2] Change '" . $change->getType() . "' detected for document ID: " . $change->getId();
                    return;
                }
                $messagesV2[] = "[V2] Change '" . $change->getType() . "' detected for document ID: " . $change->getId();
            });

            $documentChanges1->ensureSubscribedNow();
            $documentChanges2->ensureSubscribedNow();

            $this->storeTestDocument($store);

            $this->assertTrue($changes->processChanges(Duration::ofSeconds(15), function () use (&$messagesV1, &$messagesV2) {
                return !empty($messagesV1) && !empty($messagesV2);
            }));

            $subscriptionV1->close();
            $subscriptionV1->close();

            $session = $store->openSession();
            try {
                $session->delete("Test/1-A");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $expected = "[V2] Change 'Delete' detected for document ID: Test/1-A";
            $this->assertTrue($changes->processChanges(Duration::ofSeconds(15), function () use (&$messagesV2, $expected) {
                return count($messagesV2) >= 2 && in_array($expected, $messagesV2, true);
            }));

            $this->assertNotEquals(count($messagesV1), count($messagesV2));
            $this->assertContains($expected, $messagesV2);
            $this->assertNotContains("[V1] Change 'Delete' detected for document ID: Test/1-A", $messagesV2);
        } finally {
            $store->close();
        }
    }

    #[TestWith([true])]
    #[TestWith([false])]
    public function testEachSubscriberReceivesEveryNotificationTwice(bool $same): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeTestDocument($store);

            $messagesV1 = [];
            $messagesV2 = [];

            $changes = $store->changes();
            $changes->ensureConnectedNow();

            $documentChanges1 = $changes->forDocument("Test/1-A");
            $documentChanges2 = $same ? $documentChanges1 : $changes->forDocument("Test/1-A");

            $documentChanges1->subscribe(function (DocumentChange $change) use (&$messagesV1) {
                $messagesV1[] = "[V1] Change '" . $change->getType() . "' detected for document ID: " . $change->getId() . " " . $change->getChangeVector();
            });
            $documentChanges2->subscribe(function (DocumentChange $change) use (&$messagesV2) {
                $messagesV2[] = "[V2] Change '" . $change->getType() . "' detected for document ID: " . $change->getId() . " " . $change->getChangeVector();
            });

            $documentChanges1->ensureSubscribedNow();
            $documentChanges2->ensureSubscribedNow();

            $this->storeTestDocument($store);

            $this->assertTrue($changes->processChanges(Duration::ofSeconds(15), function () use (&$messagesV1, &$messagesV2) {
                return !empty($messagesV1) && !empty($messagesV2);
            }));

            $session = $store->openSession();
            try {
                $session->delete("Test/1-A");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertTrue($changes->processChanges(Duration::ofSeconds(15), function () use (&$messagesV1, &$messagesV2) {
                return count($messagesV1) >= 2 && count($messagesV2) >= 2;
            }));

            $this->assertCount(2, $messagesV1);
            $this->assertCount(2, array_unique($messagesV1));
        } finally {
            $store->close();
        }
    }

    private function storeTestDocument(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            $document = new TestDocument();
            $document->setTimeStamp((new DateTime())->format(DATE_ATOM));
            $session->store($document, "Test/1-A");
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
