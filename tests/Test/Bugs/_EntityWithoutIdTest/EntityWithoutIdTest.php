<?php

namespace tests\RavenDB\Test\Bugs\_EntityWithoutIdTest;

use RavenDB\Documents\DocumentStoreInterface;
use tests\RavenDB\RemoteTestBase;

class EntityWithoutIdTest extends RemoteTestBase
{
    public function testCanBeSaved(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store);

            $s = $store->openSession();
            try {
                for ($i = 0; $i < 5; $i++) {
                    self::assertEquals("Ayende #" . $i, $s->load(User::class, "users/" . ($i + 1) . "-A")->getName());
                }
            } finally {
                $s->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanBeUpdated(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store);

            $s = $store->openSession();
            try {
                for ($i = 0; $i < 5; $i++) {
                    $clone = $s->load(User::class, "users/" . ($i + 1) . "-A");
                    $clone->setName("Rahien #" . $i);
                }
                $s->saveChanges();
            } finally {
                $s->close();
            }

            $s = $store->openSession();
            try {
                for ($i = 0; $i < 5; $i++) {
                    self::assertEquals("Rahien #" . $i, $s->load(User::class, "users/" . ($i + 1) . "-A")->getName());
                }
            } finally {
                $s->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanBeDeleted(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store);

            $s = $store->openSession();
            try {
                for ($i = 0; $i < 5; $i++) {
                    $clone = $s->load(User::class, "users/" . ($i + 1) . "-A");
                    $s->delete($clone);
                }
                $s->saveChanges();
            } finally {
                $s->close();
            }

            $s = $store->openSession();
            try {
                for ($i = 0; $i < 5; $i++) {
                    self::assertNull($s->load(User::class, "users/" . ($i + 1) . "-A"));
                }
            } finally {
                $s->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanGetId(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store);

            $s = $store->openSession();
            try {
                for ($i = 0; $i < 5; $i++) {
                    $clone = $s->load(User::class, "users/" . ($i + 1) . "-A");
                    self::assertEquals("users/" . ($i + 1) . "-A", $s->advanced()->getDocumentId($clone));
                }
            } finally {
                $s->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storeUsers(DocumentStoreInterface $store): void
    {
        $s = $store->openSession();
        try {
            for ($i = 0; $i < 5; $i++) {
                $clone = new User();
                $clone->setName("Ayende #" . $i);
                $s->store($clone);
            }
            $s->saveChanges();
        } finally {
            $s->close();
        }
    }
}
