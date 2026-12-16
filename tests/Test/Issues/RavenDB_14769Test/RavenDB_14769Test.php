<?php

namespace tests\RavenDB\Test\Issues\RavenDB_14769Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_14769Test extends RemoteTestBase
{
    public function testShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (["Hello world! test " => 1, "Hello test" => 2, "Empty" => 3] as $name => $number) {
                    $document = new TestDocument();
                    $document->setName($name);
                    $document->setNumber($number);
                    $session->store($document);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $result1 = $session->advanced()->documentQuery(TestDocument::class)
                    ->whereNotEquals("name", null)
                    ->openSubclause()
                    ->not()
                    ->search("name", "hello")
                    ->andAlso()
                    ->not()
                    ->search("name", "test")
                    ->closeSubclause()
                    ->toList();
                $this->assertCount(1, $result1);

                $result2 = $session->advanced()->documentQuery(TestDocument::class)
                    ->whereNotEquals("name", null)
                    ->openSubclause()
                    ->not()
                    ->openSubclause()->search("name", "hello")->closeSubclause()
                    ->andAlso()
                    ->not()
                    ->openSubclause()->search("name", "test")->closeSubclause()
                    ->closeSubclause()
                    ->toList();
                $this->assertCount(1, $result2);

                $result3 = $session->advanced()->documentQuery(TestDocument::class)
                    ->whereNotEquals("name", null)
                    ->not()
                    ->openSubclause()->search("name", "hello")->closeSubclause()
                    ->andAlso()
                    ->not()
                    ->openSubclause()->search("name", "test")->closeSubclause()
                    ->toList();
                $this->assertCount(1, $result3);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
