<?php

namespace tests\RavenDB\Test\MailingList\_PhilJonesSearchTest;

use tests\RavenDB\RemoteTestBase;

class PhilJonesSearchTest extends RemoteTestBase
{
    public function testCanChangeParsingOfSearchQueries(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $query = $session->query(User::class)
                    ->search("firstName", "*Ore?n*")
                    ->getIndexQuery();

                $this->assertEquals("from 'Users' where search(firstName, \$p0)", $query->getQuery());
                $this->assertEquals("*Ore?n*", $query->getQueryParameters()["p0"]);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
