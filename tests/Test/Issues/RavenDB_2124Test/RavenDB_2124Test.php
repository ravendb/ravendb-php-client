<?php

namespace tests\RavenDB\Test\Issues\RavenDB_2124Test;

use RavenDB\Documents\Commands\PutDocumentCommand;
use tests\RavenDB\Infrastructure\Entity\Address;
use tests\RavenDB\Infrastructure\Entity\Person;
use tests\RavenDB\RemoteTestBase;

class RavenDB_2124Test extends RemoteTestBase
{
    public function testIncludeWithBadClrTypeShouldWorkForBothLoadsAndQueries(): void
    {
        $store = $this->getDocumentStore();
        try {
            $store->getRequestExecutor()->execute(new PutDocumentCommand("addresses/1", null, ["street" => "Street1"]));

            $session = $store->openSession();
            try {
                $person = new Person();
                $person->setAddressId("addresses/1");
                $person->setName("Name1");
                $session->store($person);
                $session->saveChanges();
                $personId = $person->getId();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $person = $session->include("addressId")->load(Person::class, $personId);

                $this->assertNotNull($person);
                $this->assertEquals("Name1", $person->getName());
                $this->assertEquals("addresses/1", $person->getAddressId());
                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());

                $address = $session->load(Address::class, $person->getAddressId());

                $this->assertEquals("Street1", $address->getStreet());
                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $people = $session->query(Person::class)
                    ->include("addressId")
                    ->waitForNonStaleResults()
                    ->toList();

                $this->assertCount(1, $people);

                $person = $people[0];

                $this->assertNotNull($person);
                $this->assertEquals("Name1", $person->getName());
                $this->assertEquals("addresses/1", $person->getAddressId());
                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());

                $address = $session->load(Address::class, $person->getAddressId());

                $this->assertEquals("Street1", $address->getStreet());
                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());
                $this->assertNotNull($session->advanced()->getChangeVectorFor($address));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
