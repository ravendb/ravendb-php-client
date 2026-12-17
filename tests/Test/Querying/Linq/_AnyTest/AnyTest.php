<?php

namespace tests\RavenDB\Test\Querying\Linq\_AnyTest;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\PatchOperation;
use RavenDB\Documents\Operations\PatchRequest;
use tests\RavenDB\RemoteTestBase;

class AnyTest extends RemoteTestBase
{
    public function testCanQueryArrayWithAny(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeDocs($store, [[null, ['test', 'doc', 'foo'], null]]);

            $session = $store->openSession();
            try {
                $doc = $session->query(TestDoc::class)
                    ->whereEquals('stringArray', 'foo')
                    ->firstOrDefault();

                $this->assertNotNull($doc);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanCountWithAny(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeDocs($store, [
                [null, ['one', 'two'], null],
                [null, [], null],
                [null, [], null],
            ]);

            $session = $store->openSession();
            try {
                $count = $session->query(TestDoc::class)
                    ->waitForNonStaleResults()
                    ->whereExists('stringArray')
                    ->count();

                $this->assertEquals(1, $count);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanCountWithLengthGreaterThenZero(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeDocs($store, [
                ['Value', ['one', 'two'], null],
                ['Value', [], null],
                ['Value', [], null],
            ]);

            $session = $store->openSession();
            try {
                $count = $session->query(TestDoc::class)
                    ->waitForNonStaleResults()
                    ->whereGreaterThan('stringArray.Length', 0)
                    ->andAlso()
                    ->whereEquals('someProperty', 'Value')
                    ->count();

                $this->assertEquals(1, $count);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanCountWithCountGreaterThenZero(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeDocs($store, [
                ['Value', null, ['one', 'two']],
                ['Value', null, []],
                ['Value', null, null],
            ]);

            $session = $store->openSession();
            try {
                $count = $session->query(TestDoc::class)
                    ->waitForNonStaleResults()
                    ->whereGreaterThan('stringList.Count', 0)
                    ->andAlso()
                    ->whereEquals('someProperty', 'Value')
                    ->count();

                $this->assertEquals(1, $count);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testEmptyArraysShouldBeCountedProperlyWhenUsingAny(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeDocs($store, [
                [null, ['one', 'two'], null],
                [null, [], null],
                [null, [], null],
            ]);

            $session = $store->openSession();
            try {
                $count = $session->query(TestDoc::class)
                    ->waitForNonStaleResults()
                    ->not()
                    ->whereExists('stringArray')
                    ->count();

                $this->assertEquals(2, $count);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanCountNullArraysWithAnyIfHaveAnotherPropertyStoredInTheIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeDocs($store, [
                ['Test', ['one', 'two'], null],
                ['Test', [], null],
                ['Test', [], null],
            ]);

            $session = $store->openSession();
            try {
                $count = $session->query(TestDoc::class)
                    ->waitForNonStaleResults()
                    ->not()
                    ->whereExists('stringArray')
                    ->andAlso()
                    ->whereEquals('someProperty', 'Test')
                    ->count();

                $this->assertEquals(2, $count);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storeDocs(DocumentStoreInterface $store, array $rows): void
    {
        $emptyArrayPatches = [];
        $session = $store->openSession();
        try {
            foreach ($rows as $i => [$someProperty, $stringArray, $stringList]) {
                $doc = new TestDoc();
                $doc->setSomeProperty($someProperty);
                $doc->setStringArray($stringArray);
                $doc->setStringList($stringList);
                $session->store($doc, 'testDocs/' . $i);

                foreach (['stringArray' => $stringArray, 'stringList' => $stringList] as $field => $value) {
                    if ($value === []) {
                        $emptyArrayPatches[] = ['testDocs/' . $i, 'this.' . $field . ' = [];'];
                    }
                }
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }

        // the client sends an empty PHP array as {}, so empty JSON arrays are written by a patch
        foreach ($emptyArrayPatches as [$id, $script]) {
            $store->operations()->send(new PatchOperation($id, null, PatchRequest::forScript($script)));
        }
    }
}
