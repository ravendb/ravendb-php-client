<?php

namespace tests\RavenDB\Test\Bugs\_QueryingOnEmptyStringTest;

use RavenDB\Documents\DocumentStoreInterface;
use tests\RavenDB\RemoteTestBase;

class QueryingOnEmptyStringTest extends RemoteTestBase
{
    public function testShouldNotSelectAllDocs(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUser($store, "Ayende");

            $session = $store->openSession();
            try {
                $this->assertEmpty($session->query(User::class)
                    ->whereEquals("name", "")
                    ->toList());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanFindByEmptyStringMatch(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUser($store, "");

            $session = $store->openSession();
            try {
                $this->assertNotEmpty($session->query(User::class)
                    ->whereEquals("name", "")
                    ->toList());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storeUser(DocumentStoreInterface $store, string $name): void
    {
        $session = $store->openSession();
        try {
            $user = new User();
            $user->setName($name);
            $session->store($user);
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
