<?php

namespace tests\RavenDB\Test\Issues\RavenDB_22347Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_22347Test extends RemoteTestBase
{
    public function testPatchDoesNotAffectNonDictionaryProperties(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $document = new DocumentWithMultipleProperties();
                $document->setName("Original");
                $document->setCount(10);
                $document->setValues(["Key1" => "Value1"]);
                $session->store($document, "docs/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->advanced()->patch("docs/1", "name", "Updated");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                /** @var DocumentWithMultipleProperties $doc */
                $doc = $session->load(DocumentWithMultipleProperties::class, "docs/1");
                $this->assertEquals("Updated", $doc->getName());
                $this->assertEquals(10, $doc->getCount());
                $this->assertEquals("Value1", $doc->getValues()["Key1"]);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testIncrementStillWorksWithPatchPathWrappedConstantSupport(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $document = new DocumentWithMultipleProperties();
                $document->setName("Test");
                $document->setCount(10);
                $document->setValues([]);
                $session->store($document, "docs/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->advanced()->increment("docs/1", "count", 5);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                /** @var DocumentWithMultipleProperties $doc */
                $doc = $session->load(DocumentWithMultipleProperties::class, "docs/1");
                $this->assertEquals(15, $doc->getCount());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
