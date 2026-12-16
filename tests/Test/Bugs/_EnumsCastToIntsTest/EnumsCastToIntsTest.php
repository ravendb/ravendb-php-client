<?php

namespace tests\RavenDB\Test\Bugs\_EnumsCastToIntsTest;

use RavenDB\Documents\DocumentStoreInterface;
use tests\RavenDB\RemoteTestBase;

class EnumsCastToIntsTest extends RemoteTestBase
{
    private const string ENTITY_ID = "SampleId";
    private const int KIND_NOTHING = 1;

    public function testCanCastInsideWhereClause(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeSample($store);

            $session = $store->openSession();
            try {
                $count = $session->query(SampleClass::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("to", self::ENTITY_ID)
                    ->andAlso()
                    ->whereEquals("kind", self::KIND_NOTHING)
                    ->count();

                $this->assertEquals(1, $count);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanGetQueryResults(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeSample($store);

            $session = $store->openSession();
            try {
                $to = $session->query(SampleClass::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("to", self::ENTITY_ID)
                    ->andAlso()
                    ->whereEquals("kind", self::KIND_NOTHING)
                    ->selectFields(null, "to")
                    ->first();

                $this->assertEquals(self::ENTITY_ID, $to);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storeSample(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            $sample = new SampleClass();
            $sample->setTo(self::ENTITY_ID);
            $sample->setKind(self::KIND_NOTHING);
            $session->store($sample);
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
