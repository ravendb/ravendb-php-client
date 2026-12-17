<?php

namespace tests\RavenDB\Test\Querying\Linq\_ContainsTest;

use tests\RavenDB\RemoteTestBase;

class ContainsTest extends RemoteTestBase
{
    public function testCanQueryListWithContainsAny(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $doc = new TestDoc();
                $doc->setStringArray(['test', 'doc', 'foo']);
                $session->store($doc);
                $session->saveChanges();

                $items = ['a', 'b', 'c'];
                $query = $session->query(TestDoc::class)
                    ->containsAny('stringArray', $items)
                    ->andAlso()
                    ->whereEquals('someProperty', 'somethingElse');

                $indexQuery = $query->getIndexQuery();
                $this->assertEquals("from 'TestDocs' where stringArray in (\$p0) and someProperty = \$p1", $indexQuery->getQuery());
                $this->assertEquals($items, $indexQuery->getQueryParameters()['p0']->getArrayCopy());
                $this->assertEquals('somethingElse', $indexQuery->getQueryParameters()['p1']);

                $results = $session->query(TestDoc::class)
                    ->waitForNonStaleResults()
                    ->containsAny('stringArray', ['test', 'NOTmatch'])
                    ->toList();
                $this->assertCount(1, $results);

                $noResults = $session->query(TestDoc::class)
                    ->containsAny('stringArray', ['NOTmatch', 'random'])
                    ->toList();
                $this->assertCount(0, $noResults);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanQueryListWithContainsAll(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $doc = new TestDoc();
                $doc->setStringArray(['test', 'doc', 'foo']);
                $session->store($doc);
                $session->saveChanges();

                $items = ['a', 'b', 'c'];
                $query = $session->query(TestDoc::class)
                    ->containsAll('stringArray', $items)
                    ->andAlso()
                    ->whereEquals('someProperty', 'somethingElse');

                $indexQuery = $query->getIndexQuery();
                $this->assertEquals("from 'TestDocs' where stringArray all in (\$p0) and someProperty = \$p1", $indexQuery->getQuery());
                $this->assertEquals($items, $indexQuery->getQueryParameters()['p0']->getArrayCopy());
                $this->assertEquals('somethingElse', $indexQuery->getQueryParameters()['p1']);

                $results = $session->query(TestDoc::class)
                    ->waitForNonStaleResults()
                    ->containsAll('stringArray', ['test', 'doc', 'foo'])
                    ->toList();
                $this->assertCount(1, $results);

                $noResults = $session->query(TestDoc::class)
                    ->containsAll('stringArray', ['test', 'doc', 'foo', 'NOTmatch'])
                    ->toList();
                $this->assertCount(0, $noResults);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
