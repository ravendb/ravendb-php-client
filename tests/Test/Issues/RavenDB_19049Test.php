<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Exceptions\Documents\Attachments\InvalidAttachmentRangeException;
use RavenDB\Exceptions\IllegalArgumentException;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_19049Test extends RemoteTestBase
{
    private const ID = "users/1";
    private const NAME = "file.txt";

    private function storeAttachment(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            $user = new User();
            $user->setName("Fitzchak");
            $session->store($user, self::ID);
            $session->advanced()->attachments()->store($user, self::NAME, implode(array_map("chr", [1, 2, 3, 4, 5, 6, 7, 8, 9])));
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    public function testReturnsRange(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeAttachment($store);

            $session = $store->openSession();
            try {
                $attachment = $session->advanced()->attachments()->getRange(self::ID, self::NAME, 3, 5);

                $this->assertEquals(9, $attachment->getDetails()->getSize());
                $this->assertEquals(implode(array_map("chr", [4, 5, 6])), $attachment->getData());

                $user = $session->load(User::class, self::ID);
                $attachment = $session->advanced()->attachments()->getRange($user, self::NAME, 7, null);
                $this->assertEquals(implode(array_map("chr", [8, 9])), $attachment->getData());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testThrowsForUnsupportedRange(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeAttachment($store);

            $session = $store->openSession();
            try {
                $attachments = $session->advanced()->attachments();

                try {
                    $attachments->getRange(self::ID, self::NAME, 999, 1000);
                    $this->fail("Expected InvalidAttachmentRangeException");
                } catch (InvalidAttachmentRangeException $e) {
                    $this->assertStringContainsString("'999-1000'", $e->getMessage());
                }

                foreach ([[-5, 5], [10, 5]] as [$from, $to]) {
                    try {
                        $attachments->getRange(self::ID, self::NAME, $from, $to);
                        $this->fail("Expected IllegalArgumentException for range " . $from . "-" . $to);
                    } catch (IllegalArgumentException $e) {
                        $this->assertStringContainsString("Invalid attachment range", $e->getMessage());
                    }
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
