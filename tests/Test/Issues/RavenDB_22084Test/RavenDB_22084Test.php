<?php

namespace tests\RavenDB\Test\Issues\RavenDB_22084Test;

use RavenDB\Constants\DocumentsMetadata;
use RavenDB\Documents\Commands\GetDocumentsCommand;
use RavenDB\Documents\DocumentStore;
use RavenDB\Documents\DocumentStoreInterface;
use tests\RavenDB\RemoteTestBase;

class RavenDB_22084Test extends RemoteTestBase
{
    private bool $saveEnumsAsIntegers = false;
    private bool $saveEnumsAsIntegersForPatching = false;

    protected function customizeStore(DocumentStore &$store): void
    {
        $store->getConventions()->setSaveEnumsAsIntegers($this->saveEnumsAsIntegers);
        $store->getConventions()->setSaveEnumsAsIntegersForPatching($this->saveEnumsAsIntegersForPatching);
    }

    public function testStoreOnDictionaryWithEnumValuesShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            $id = $this->storeEntity($store, Machine::create());

            $this->assertEquals('{"checks":{"Engine":"Good","Gears":"Good"}}', $this->getRawJson($store, $id));
        } finally {
            $store->close();
        }
    }

    public function testStoreOnDictionaryWithEnumValuesAndSaveEnumsAsIntegersShouldWork(): void
    {
        $this->saveEnumsAsIntegers = true;
        $store = $this->getDocumentStore();
        try {
            $id = $this->storeEntity($store, Machine::create());

            $this->assertEquals('{"checks":{"Engine":1,"Gears":1}}', $this->getRawJson($store, $id));
        } finally {
            $store->close();
        }
    }

    public function testPatchOnDictionaryWithEnumValuesShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            $id = $this->storeEntity($store, Machine::create());

            $this->patch($store, $id, 'checks.Engine', Status::Bad);

            $this->assertEquals('{"checks":{"Engine":"Bad","Gears":"Good"}}', $this->getRawJson($store, $id));
        } finally {
            $store->close();
        }
    }

    public function testPatchOnDictionaryWithEnumValuesAndSaveEnumsAsIntegersShouldBeInconsistent(): void
    {
        $this->saveEnumsAsIntegers = true;
        $store = $this->getDocumentStore();
        try {
            $id = $this->storeEntity($store, Machine::create());
            $this->assertEquals('{"checks":{"Engine":1,"Gears":1}}', $this->getRawJson($store, $id));

            $this->patch($store, $id, 'checks.Engine', Status::Bad);

            $this->assertEquals('{"checks":{"Engine":"Bad","Gears":1}}', $this->getRawJson($store, $id));
        } finally {
            $store->close();
        }
    }

    public function testPatchOnDictionaryWithEnumValuesAndSaveEnumsAsIntegersAndSaveEnumsAsIntegersForPatchingShouldWork(): void
    {
        $this->saveEnumsAsIntegers = true;
        $this->saveEnumsAsIntegersForPatching = true;
        $store = $this->getDocumentStore();
        try {
            $id = $this->storeEntity($store, Machine::create());

            $this->patch($store, $id, 'checks.Engine', Status::Bad);

            $this->assertEquals('{"checks":{"Engine":2,"Gears":1}}', $this->getRawJson($store, $id));
        } finally {
            $store->close();
        }
    }

    public function testPatchOnEnumPropertyAndSaveEnumsAsIntegersShouldBeInconsistent(): void
    {
        $this->saveEnumsAsIntegers = true;
        $store = $this->getDocumentStore();
        try {
            $id = $this->storeEntity($store, new Thing());
            $this->assertEquals('{"status":0}', $this->getRawJson($store, $id));

            $this->patch($store, $id, 'status', Status::Bad);

            $this->assertEquals('{"status":"Bad"}', $this->getRawJson($store, $id));
        } finally {
            $store->close();
        }
    }

    public function testPatchOnEnumPropertyAndSaveEnumsAsIntegersAndSaveEnumsAsIntegersForPatchingShouldWork(): void
    {
        $this->saveEnumsAsIntegers = true;
        $this->saveEnumsAsIntegersForPatching = true;
        $store = $this->getDocumentStore();
        try {
            $id = $this->storeEntity($store, new Thing());
            $this->assertEquals('{"status":0}', $this->getRawJson($store, $id));

            $this->patch($store, $id, 'status', Status::Bad);

            $this->assertEquals('{"status":2}', $this->getRawJson($store, $id));

            $session = $store->openSession();
            try {
                $this->assertSame(Status::Bad, $session->load(Thing::class, $id)->getStatus());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testWithAddOrPatch(): void
    {
        $this->saveEnumsAsIntegers = true;
        $this->saveEnumsAsIntegersForPatching = true;
        $store = $this->getDocumentStore();
        try {
            $entity = Machine::create();
            $id = $this->storeEntity($store, $entity);

            $session = $store->openSession();
            try {
                $session->advanced()->addOrPatch($id, $entity, 'checks.Breaks', Status::Good);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertEquals('{"checks":{"Engine":1,"Gears":1,"Breaks":1}}', $this->getRawJson($store, $id));
        } finally {
            $store->close();
        }
    }

    public function testWithDictionaryAdderPatch(): void
    {
        $this->saveEnumsAsIntegers = true;
        $this->saveEnumsAsIntegersForPatching = true;
        $store = $this->getDocumentStore();
        try {
            $id = $this->storeEntity($store, Machine::create());

            $session = $store->openSession();
            try {
                $item = $session->load(Machine::class, $id);
                $session->advanced()->patchObject($item, 'checks', function ($dict) {
                    $dict->put(Parts::Breaks->name, Status::Bad);
                });
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertEquals('{"checks":{"Engine":1,"Gears":1,"Breaks":2}}', $this->getRawJson($store, $id));
        } finally {
            $store->close();
        }
    }

    public function testWithListAdderPatch(): void
    {
        $this->saveEnumsAsIntegers = true;
        $this->saveEnumsAsIntegersForPatching = true;
        $store = $this->getDocumentStore();
        try {
            $id = $this->storeEntity($store, new Stuff());

            $session = $store->openSession();
            try {
                $item = $session->load(Stuff::class, $id);
                $session->advanced()->patchArray($item, 'parts', function ($parts) {
                    $parts->add(Parts::Gears);
                });
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertEquals('{"parts":[42,102]}', $this->getRawJson($store, $id));
        } finally {
            $store->close();
        }
    }

    public function testQueryOnEnumPropertyUsesStoredRepresentation(): void
    {
        foreach ([false, true] as $saveEnumsAsIntegers) {
            $this->saveEnumsAsIntegers = $saveEnumsAsIntegers;
            $store = $this->getDocumentStore();
            try {
                $thing = new Thing();
                $thing->setStatus(Status::Good);
                $this->storeEntity($store, $thing);
                $this->storeEntity($store, new Thing());

                $session = $store->openSession();
                try {
                    $results = $session->query(Thing::class)
                        ->waitForNonStaleResults()
                        ->whereEquals('status', Status::Good)
                        ->toList();

                    $this->assertCount(1, $results);
                    $this->assertSame(Status::Good, $results[0]->getStatus());
                } finally {
                    $session->close();
                }
            } finally {
                $store->close();
            }
        }
    }

    private function storeEntity(DocumentStoreInterface $store, object $entity): string
    {
        $session = $store->openSession();
        try {
            $session->store($entity);
            $session->saveChanges();
            return $session->advanced()->getDocumentId($entity);
        } finally {
            $session->close();
        }
    }

    private function patch(DocumentStoreInterface $store, string $id, string $path, mixed $value): void
    {
        $session = $store->openSession();
        try {
            $session->advanced()->patch($id, $path, $value);
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private function getRawJson(DocumentStoreInterface $store, string $id): string
    {
        $command = GetDocumentsCommand::forSingleDocument($id);
        $store->getRequestExecutor()->execute($command);
        $document = $command->getResult()->getResults()[0];
        unset($document[DocumentsMetadata::KEY]);
        return json_encode($document);
    }
}
