<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Constants\DocumentsMetadata;
use RavenDB\Documents\Commands\GetDocumentsCommand;
use RavenDB\Documents\DocumentStore;
use stdClass;
use tests\RavenDB\RemoteTestBase;

class RavenDB_13338Test extends RemoteTestBase
{
    private bool $addIdFieldToDynamicObjects = true;
    private bool $customizeDynamicNames = false;

    protected function customizeStore(DocumentStore &$store): void
    {
        $store->getConventions()->setAddIdFieldToDynamicObjects($this->addIdFieldToDynamicObjects);

        if ($this->customizeDynamicNames) {
            $store->getConventions()->setFindCollectionNameForDynamic(fn(stdClass $o) => $o->Type . "s");
            $store->getConventions()->setFindPhpClassNameForDynamic(fn(stdClass $o) => "Dynamic" . $o->Type);
        }
    }

    public function testSkipAddingIdFieldToDynamicObjectShouldWork(): void
    {
        $this->addIdFieldToDynamicObjects = false;
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $o = new stdClass();
                $o->Name = "Grisha";
                $session->store($o);

                $this->assertFalse(property_exists($o, 'Id'));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $loadObject = $session->load(stdClass::class, "stdclasses/1-A");
                $this->assertNotNull($loadObject);
                $this->assertEquals("Grisha", $loadObject->Name);
                $this->assertFalse(property_exists($loadObject, 'Id'));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testDynamicObjectIdShouldBeStrippedFromDocument(): void
    {
        $id = "stdclasses/1-A";

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $o = new stdClass();
                $o->Name = "Egor";
                $session->store($o);

                $this->assertEquals($id, $o->Id);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $loadObject = $session->load(stdClass::class, $id);
                $this->assertNotNull($loadObject);
                $this->assertEquals("Egor", $loadObject->Name);
                $this->assertEquals($id, $loadObject->Id);
            } finally {
                $session->close();
            }

            $command = GetDocumentsCommand::forSingleDocument($id);
            $store->getRequestExecutor()->execute($command);
            $document = $command->getResult()->getResults()[0];
            unset($document[DocumentsMetadata::KEY]);
            $this->assertEquals(["Name" => "Egor"], $document);
        } finally {
            $store->close();
        }
    }

    public function testCanCustomizeCollectionAndClassNameForDynamicObjects(): void
    {
        $this->customizeDynamicNames = true;
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $o = new stdClass();
                $o->Type = "Car";
                $session->store($o);
                $session->saveChanges();

                $this->assertEquals("cars/1-A", $o->Id);
                $metadata = $session->advanced()->getMetadataFor($o);
                $this->assertEquals("Cars", $metadata->get(DocumentsMetadata::COLLECTION));
                $this->assertEquals("DynamicCar", $metadata->get(DocumentsMetadata::RAVEN_PHP_TYPE));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
