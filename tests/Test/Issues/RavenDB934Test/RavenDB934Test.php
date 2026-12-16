<?php

namespace tests\RavenDB\Test\Issues\RavenDB934Test;

use RavenDB\Documents\DocumentStoreInterface;
use stdClass;
use tests\RavenDB\RemoteTestBase;

class RavenDB934Test extends RemoteTestBase
{
    public function testLowLevelExportsByDoc(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store);

            $session = $store->openSession();
            try {
                $this->assertEquals(1501, iterator_count($session->advanced()->streamStartingWith(stdClass::class, '')));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testLowLevelExportsByDocPrefixRemote(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store);

            $session = $store->openSession();
            try {
                $this->assertEquals(1500, iterator_count($session->advanced()->streamStartingWith(stdClass::class, 'users/')));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testHighLevelExportsByDocPrefixRemote(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUsers($store);

            $count = 0;
            $session = $store->openSession();
            try {
                foreach ($session->advanced()->streamStartingWith(User::class, 'users/') as $result) {
                    $count++;
                    $this->assertInstanceOf(User::class, $result->getDocument());
                }
            } finally {
                $session->close();
            }
            $this->assertEquals(1500, $count);
        } finally {
            $store->close();
        }
    }

    private function storeUsers(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            for ($i = 0; $i < 1500; $i++) {
                $session->store(new User());
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
