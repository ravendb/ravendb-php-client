<?php

namespace tests\RavenDB\Test\MailingList\_RavenDbPutTest;

use tests\RavenDB\RemoteTestBase;

class RavenDbPutTest extends RemoteTestBase
{
    public function testStrangelyPutsAfterJustAQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (["Hello", "Baby", "Deer"] as $name) {
                    $book = new Book();
                    $book->setName($name);
                    $session->store($book);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->query(Book::class)
                    ->waitForNonStaleResults()
                    ->toList();

                $old = $session->advanced()->getNumberOfRequests();
                $session->saveChanges();
                $this->assertEquals($old, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
