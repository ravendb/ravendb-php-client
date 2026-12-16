<?php

namespace tests\RavenDB\Test\Client\Attachments;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\Attachments\AttachmentName;
use RavenDB\Documents\Operations\Attachments\AttachmentRequest;
use RavenDB\Documents\Operations\Attachments\PutAttachmentOperation;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class AttachmentsStreamTest extends RemoteTestBase
{
    private const ID = "users/1";
    private const ATTACHMENT_NAME = "Typical attachment name";

    public function testCanGetOneAttachment(): void
    {
        foreach ([1024, 32 * 1024, 256 * 1024, 1024 * 1024] as $size) {
            $this->assertCanGetOneAttachment($size);
        }
    }

    private function assertCanGetOneAttachment(int $size): void
    {
        $content = random_bytes($size);

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("su");
                $session->store($user, self::ID);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $store->operations()->send(new PutAttachmentOperation(self::ID, self::ATTACHMENT_NAME, $content, "application/zip"));

            $session = $store->openSession();
            try {
                $user = $session->load(User::class, self::ID);
                $results = $session->advanced()->attachments()->get($this->requestsFor($session->advanced()->attachments()->getNames($user)));

                $this->assertCount(1, $results);
                $this->assertEquals(self::ATTACHMENT_NAME, $results[0]->getDetails()->getName());
                $this->assertEquals($size, $results[0]->getDetails()->getSize());
                $this->assertEquals("application/zip", $results[0]->getDetails()->getContentType());
                $this->assertTrue($content === $results[0]->getData());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanConsumeStream(): void
    {
        foreach ([1, 10, 100] as $count) {
            $store = $this->getDocumentStore();
            try {
                $attachments = $this->storeAttachments($store, $count, fn() => 32 * 1024);
                $this->assertAttachmentsMatch($store, $attachments);
            } finally {
                $store->close();
            }
        }
    }

    public function testCanGetListOfAttachmentsAndReadOrdered(): void
    {
        foreach ([[10, 3], [10, 1024], [1, 32768], [10, 32768], [100, 3]] as [$count, $size]) {
            $store = $this->getDocumentStore();
            try {
                $attachments = $this->storeAttachments($store, $count, fn() => $size);
                $this->assertAttachmentsMatch($store, $attachments);
            } finally {
                $store->close();
            }
        }
    }

    public function testCanGetListOfDifferentAttachmentsAndRead(): void
    {
        foreach ([1, 10] as $count) {
            $store = $this->getDocumentStore();
            try {
                $attachments = $this->storeAttachments($store, $count, fn(int $i) => self::factorial($i + 1) % (1024 * 1024) + 1);
                $this->assertAttachmentsMatch($store, $attachments);
            } finally {
                $store->close();
            }
        }
    }

    public function testCanSendNonExistingListOfAttachments(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("su");
                $session->store($user, self::ID);
                $session->advanced()->attachments()->store(self::ID, self::ATTACHMENT_NAME, random_bytes(32 * 1024), "application/zip");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $attachments = $session->advanced()->attachments();

                $this->assertCount(0, $attachments->get([]));
                $this->assertCount(0, $attachments->get([new AttachmentRequest("users/1", "1")]));
                $this->assertCount(0, $attachments->get([new AttachmentRequest("users/2", "1")]));

                $results = $attachments->get([
                    new AttachmentRequest("users/1", "1"),
                    new AttachmentRequest("users/1", self::ATTACHMENT_NAME),
                    new AttachmentRequest("users/2", "1"),
                ]);

                $this->assertCount(1, $results);
                $this->assertEquals(self::ATTACHMENT_NAME, $results[0]->getDetails()->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storeAttachments(DocumentStoreInterface $store, int $count, callable $sizeOf): array
    {
        $attachments = [];

        $session = $store->openSession();
        try {
            $user = new User();
            $user->setName("su");
            $session->store($user, self::ID);

            for ($i = 0; $i < $count; $i++) {
                $name = self::ATTACHMENT_NAME . "_" . $i;
                $attachments[$name] = random_bytes($sizeOf($i));
                $session->advanced()->attachments()->store(self::ID, $name, $attachments[$name], "application/zip");
            }

            $session->saveChanges();
        } finally {
            $session->close();
        }

        return $attachments;
    }

    private function assertAttachmentsMatch(DocumentStoreInterface $store, array $attachments): void
    {
        $session = $store->openSession();
        try {
            $user = $session->load(User::class, self::ID);
            $results = $session->advanced()->attachments()->get($this->requestsFor($session->advanced()->attachments()->getNames($user)));

            $this->assertCount(count($attachments), $results);
            foreach ($results as $result) {
                $this->assertTrue($attachments[$result->getDetails()->getName()] === $result->getData());
            }
        } finally {
            $session->close();
        }
    }

    private function requestsFor(iterable $names): array
    {
        $requests = [];
        /** @var AttachmentName $name */
        foreach ($names as $name) {
            $requests[] = new AttachmentRequest(self::ID, $name->getName());
        }
        return $requests;
    }

    private static function factorial(int $n): int
    {
        return $n <= 1 ? 1 : $n * self::factorial($n - 1);
    }
}
