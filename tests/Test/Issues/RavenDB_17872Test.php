<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Session\SessionOptions;
use RavenDB\Documents\Session\TransactionMode;
use RavenDB\Documents\DocumentStoreInterface;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_17872Test extends RemoteTestBase
{
    private const string ID = "testObjs/0";
    private const string METADATA_PROP_NAME = "RandomProp";
    private const string METADATA_VALUE = "RandomValue";

    private static function clusterWideOptions(): SessionOptions
    {
        $sessionOptions = new SessionOptions();
        $sessionOptions->setTransactionMode(TransactionMode::clusterWide());
        return $sessionOptions;
    }

    private function createCompareExchangeValue(DocumentStoreInterface $store): void
    {
        $session = $store->openSession(self::clusterWideOptions());
        try {
            $session->advanced()->clusterTransaction()->createCompareExchangeValue(self::ID, new User());
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private function putMetadata(DocumentStoreInterface $store, array $metadata): void
    {
        $session = $store->openSession(self::clusterWideOptions());
        try {
            $entity = $session->advanced()->clusterTransaction()->getCompareExchangeValue(User::class, self::ID);
            foreach ($metadata as $key => $value) {
                $entity->getMetadata()->put($key, $value);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private function assertMetadataValue(DocumentStoreInterface $store, string $expectedValue): void
    {
        $session = $store->openSession(self::clusterWideOptions());
        try {
            $entity = $session->advanced()->clusterTransaction()->getCompareExchangeValue(User::class, self::ID);
            $this->assertTrue($entity->getMetadata()->containsKey(self::METADATA_PROP_NAME));
            $this->assertEquals($expectedValue, $entity->getMetadata()->get(self::METADATA_PROP_NAME));
        } finally {
            $session->close();
        }
    }

    public function testCompareExchangeMetadataCreateWithoutPropChange(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->createCompareExchangeValue($store);
            $this->putMetadata($store, [self::METADATA_PROP_NAME => self::METADATA_VALUE]);
            $this->assertMetadataValue($store, self::METADATA_VALUE);
        } finally {
            $store->close();
        }
    }

    public function testCompareExchangeMetadataCreateAndTryToChangeToSameVal(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->createCompareExchangeValue($store);
            $this->putMetadata($store, [self::METADATA_PROP_NAME => self::METADATA_VALUE]);
            $this->putMetadata($store, [self::METADATA_PROP_NAME => self::METADATA_VALUE]);
            $this->assertMetadataValue($store, self::METADATA_VALUE);
        } finally {
            $store->close();
        }
    }

    public function testCompareExchangeMetadataCreateAndTryToChangeToDifferentVal(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->createCompareExchangeValue($store);
            $this->putMetadata($store, [self::METADATA_PROP_NAME => self::METADATA_VALUE]);
            $this->putMetadata($store, [self::METADATA_PROP_NAME => self::METADATA_VALUE . "1"]);
            $this->assertMetadataValue($store, self::METADATA_VALUE . "1");
        } finally {
            $store->close();
        }
    }

    public function testCompareExchangeMetadataDontDoAnything(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->createCompareExchangeValue($store);

            $session = $store->openSession(self::clusterWideOptions());
            try {
                $entity = $session->advanced()->clusterTransaction()->getCompareExchangeValue(User::class, self::ID);
                $entity->getValue()->setName("Changed");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession(self::clusterWideOptions());
            try {
                $entity = $session->advanced()->clusterTransaction()->getCompareExchangeValue(User::class, self::ID);
                $this->assertTrue(!$entity->hasMetadata() || $entity->getMetadata()->isEmpty());
                $this->assertStringContainsString("Changed", $entity->getValue()->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCompareExchangeNestedMetadataCreateWithoutPropChange(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->createCompareExchangeValue($store);
            $this->putMetadata($store, ["Custom-Metadata" => ["bbbb" => 2]]);

            $session = $store->openSession(self::clusterWideOptions());
            try {
                $entity = $session->advanced()->clusterTransaction()->getCompareExchangeValue(User::class, self::ID);
                $this->assertEquals(2, $entity->getMetadata()->get("Custom-Metadata")["bbbb"]);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCompareExchangeDoubleNestedMetadataCreateWithoutPropChange(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->createCompareExchangeValue($store);
            $this->putMetadata($store, ["Custom-Metadata" => ["123" => ["aaaa" => 1], "321" => ["bbbb" => 2]]]);

            $session = $store->openSession(self::clusterWideOptions());
            try {
                $entity = $session->advanced()->clusterTransaction()->getCompareExchangeValue(User::class, self::ID);
                $customMetadata = $entity->getMetadata()->get("Custom-Metadata");
                $this->assertEquals(1, $customMetadata["123"]["aaaa"]);
                $this->assertEquals(2, $customMetadata["321"]["bbbb"]);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
