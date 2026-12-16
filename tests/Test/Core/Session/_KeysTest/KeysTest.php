<?php

namespace tests\RavenDB\Test\Core\Session\_KeysTest;

use RavenDB\Documents\DocumentStore;
use tests\RavenDB\Infrastructure\Entity\Address;
use tests\RavenDB\Infrastructure\Entity\Company;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class KeysTest extends RemoteTestBase
{
    protected function customizeStore(DocumentStore &$store): void
    {
        $conventions = $store->getConventions();
        $conventions->registerIdConvention(User::class, fn(string $databaseName, User $entity) => "def/" . $entity->getName());
        $conventions->registerIdConvention(TShirt::class, fn(string $databaseName, TShirt $entity) => "ts/" . $entity->getReleaseYear());
    }

    public function testGetDocumentId(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new UserWithoutId();
                $user->setName("John");
                $session->store($user);

                $this->assertEquals("UserWithoutIds/1-A", $session->advanced()->getDocumentId($user));
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $user = new UserWithoutId();
                $user->setName("John");
                $this->assertNull($session->advanced()->getDocumentId($user));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testKeyGeneration(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("John");
                $session->store($user);

                $this->assertEquals("def/John", $user->getId());
            } finally {
                $session->close();
            }

            $conventions = $store->getConventions();
            $this->assertEquals("def/", $conventions->generateDocumentId($store->getDatabase(), new User()));
            $this->assertEquals("def/", $conventions->generateDocumentId($store->getDatabase(), new User()));

            $this->assertEquals("addresses/1-A", $conventions->generateDocumentId($store->getDatabase(), new Address()));
            $this->assertEquals("companies/1-A", $conventions->generateDocumentId($store->getDatabase(), new Company()));
        } finally {
            $store->close();
        }
    }

    public function testKeyGenerationOnLoad(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $shirt = new TShirt();
                $shirt->setManufacturer("Test1");
                $shirt->setReleaseYear(1999);
                $session->store($shirt);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $shirt = $session->load(TShirt::class, "ts/1999");
                $this->assertEquals("Test1", $shirt->getManufacturer());
                $this->assertEquals(1999, $shirt->getReleaseYear());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
