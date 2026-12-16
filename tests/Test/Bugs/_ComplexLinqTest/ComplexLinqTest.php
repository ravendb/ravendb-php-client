<?php

namespace tests\RavenDB\Test\Bugs\_ComplexLinqTest;

use DateTime;
use tests\RavenDB\RemoteTestBase;

class ComplexLinqTest extends RemoteTestBase
{
    public function testQueryOnNegation(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $birthDate = new DateTime("2001-01-01");

                $query = $session->query(Client::class)
                    ->whereNotEquals("firstName", "Ayende")
                    ->andAlso()
                    ->whereEquals("lastName", "Rahien")
                    ->andAlso()
                    ->whereEquals("birthDate", $birthDate)
                    ->andAlso()
                    ->whereEquals("country", "Israel");

                $indexQuery = $query->getIndexQuery();
                $this->assertEquals("from 'Clients' where firstName != \$p0 and lastName = \$p1 and birthDate = \$p2 and country = \$p3", $indexQuery->getQuery());
                $this->assertEquals("Ayende", $indexQuery->getQueryParameters()["p0"]);
                $this->assertEquals("Rahien", $indexQuery->getQueryParameters()["p1"]);
                $this->assertEquals($birthDate, $indexQuery->getQueryParameters()["p2"]);
                $this->assertEquals("Israel", $indexQuery->getQueryParameters()["p3"]);

                $this->assertEmpty($query->toList());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testQueryOnMultipleItems(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $birthDate = new DateTime("2001-01-01");

                $query = $session->query(Client::class)
                    ->whereEquals("firstName", "Ayende")
                    ->andAlso()
                    ->whereEquals("lastName", "Rahien")
                    ->andAlso()
                    ->whereEquals("birthDate", $birthDate)
                    ->andAlso()
                    ->whereEquals("country", "Israel");

                $indexQuery = $query->getIndexQuery();
                $this->assertEquals("from 'Clients' where firstName = \$p0 and lastName = \$p1 and birthDate = \$p2 and country = \$p3", $indexQuery->getQuery());
                $this->assertEquals("Ayende", $indexQuery->getQueryParameters()["p0"]);
                $this->assertEquals("Rahien", $indexQuery->getQueryParameters()["p1"]);
                $this->assertEquals($birthDate, $indexQuery->getQueryParameters()["p2"]);
                $this->assertEquals("Israel", $indexQuery->getQueryParameters()["p3"]);

                $this->assertEmpty($query->toList());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
