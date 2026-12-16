<?php

namespace tests\RavenDB\Test\Issues\IAsyncDocumentSessionExtensionsTest;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Session\DocumentSessionInterface;
use tests\RavenDB\RemoteTestBase;

class IAsyncDocumentSessionExtensionsTest extends RemoteTestBase
{
    public function testCanStreamWithSkip(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store, 10);

            $count = 0;
            $session = $store->openSession();
            try {
                foreach ($session->advanced()->streamStartingWith(User::class, 'users/', null, 6, 10) as $result) {
                    $count++;
                    $this->assertInstanceOf(User::class, $result->getDocument());
                }
            } finally {
                $session->close();
            }
            $this->assertEquals(4, $count);
        } finally {
            $store->close();
        }
    }

    public function testCanStreamStartWith(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store, 10);

            $count = 0;
            $previousId = '';
            $session = $store->openSession();
            try {
                foreach ($session->advanced()->streamStartingWith(User::class, 'users/') as $result) {
                    $count++;
                    $this->assertLessThan(0, strcasecmp($previousId, $result->getId()));
                    $previousId = $result->getId();
                    $this->assertInstanceOf(User::class, $result->getDocument());
                }
            } finally {
                $session->close();
            }
            $this->assertEquals(10, $count);
        } finally {
            $store->close();
        }
    }

    public function testCanStreamStartWithAndStartAfter(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new User(), 'users/1');
                $session->store(new User(), 'users/3');
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertEquals(2, $this->getStreamCount($session, 'users/0'));
                $this->assertEquals(1, $this->getStreamCount($session, 'users/1'));
                $this->assertEquals(1, $this->getStreamCount($session, 'users/2'));
                $this->assertEquals(0, $this->getStreamCount($session, 'users/3'));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function getStreamCount(DocumentSessionInterface $session, string $startAfter): int
    {
        return iterator_count($session->advanced()->streamStartingWith(User::class, 'users/', startAfter: $startAfter));
    }

    private function storeUsers(DocumentStoreInterface $store, int $count): void
    {
        $session = $store->openSession();
        try {
            for ($i = 0; $i < $count; $i++) {
                $user = new User();
                $user->setName('Geralt of Rivia ' . $i);
                $user->setDescription("If I'm to choose between one evil and another, I'd rather not choose at all.");
                $session->store($user);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
