<?php

namespace tests\RavenDB\Test\Client\BulkInsert;

use DateTime;
use RavenDB\Exceptions\Documents\BulkInsert\BulkInsertInvalidOperationException;
use RavenDB\Exceptions\IllegalArgumentException;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class BulkInsertAttachmentsTest extends RemoteTestBase
{
    public function testStoreManyAttachmentsAndDocs(): void
    {
        $store = $this->getDocumentStore();
        try {
            $attachments = [];
            $bulkInsert = $store->bulkInsert();
            for ($i = 0; $i < 10; $i++) {
                $user = new User();
                $user->setName("user" . $i);
                $bulkInsert->store($user, "users/" . $i);

                $attachments[$i] = random_bytes(16 + $i);
                $bulkInsert->attachmentsFor("users/" . $i)->store("file" . $i, $attachments[$i], "application/octet-stream");
            }
            $bulkInsert->close();

            $session = $store->openSession();
            try {
                for ($i = 0; $i < 10; $i++) {
                    $result = $session->advanced()->attachments()->get("users/" . $i, "file" . $i);
                    $this->assertEquals($attachments[$i], $result->getData());
                    $this->assertEquals("application/octet-stream", $result->getDetails()->getContentType());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testStoreAttachmentsLargerThanOneBatch(): void
    {
        $store = $this->getDocumentStore();
        try {
            $attachment = random_bytes(3 * 1024 * 1024);
            $stream = fopen('php://memory', 'r+');
            fwrite($stream, $attachment);
            rewind($stream);

            $bulkInsert = $store->bulkInsert();
            $bulkInsert->store(new User(), "users/1");
            $bulkInsert->attachmentsFor("users/1")->store("big", $stream);
            $bulkInsert->attachmentsFor("users/1")->store("small", "abc");
            $bulkInsert->close();

            $session = $store->openSession();
            try {
                $this->assertEquals($attachment, $session->advanced()->attachments()->get("users/1", "big")->getData());
                $this->assertEquals("abc", $session->advanced()->attachments()->get("users/1", "small")->getData());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testStoreShouldThrowIfRunningTimeSeriesBulkInsert(): void
    {
        $store = $this->getDocumentStore();
        try {
            $bulkInsert = $store->bulkInsert();
            $bulkInsert->store(new User(), "users/1");
            $timeSeries = $bulkInsert->timeSeriesFor("users/1", "heartbeat");
            $timeSeries->append(new DateTime(), 1);
            try {
                $bulkInsert->attachmentsFor("users/1")->store("name", "abc");
                $this->fail("Should have thrown");
            } catch (BulkInsertInvalidOperationException $e) {
                $this->assertStringContainsString("There is an already running time series operation, did you forget to close it?", $e->getMessage());
            }
            $timeSeries->close();
            $bulkInsert->close();
        } finally {
            $store->close();
        }
    }

    public function testStoreNullId(): void
    {
        $store = $this->getDocumentStore();
        try {
            $bulkInsert = $store->bulkInsert();
            $this->expectException(IllegalArgumentException::class);
            $this->expectExceptionMessage("Document id cannot be null or empty");
            $bulkInsert->attachmentsFor(null);
        } finally {
            $store->close();
        }
    }
}
