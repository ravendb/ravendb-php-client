<?php

namespace tests\RavenDB\Test\Core\Session\_IncludesTest;

use tests\RavenDB\Infrastructure\Entity\Address;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class IncludesTest extends RemoteTestBase
{
    public function testBasicInclude(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->setId("users/1");
                $user->setAddressId("addresses/1");
                $user->setName("John");

                $address = new Address();
                $address->setId("addresses/1");
                $address->setCity("New York");
                $address->setCountry("USA");
                $address->setStreet("Wall Street");

                $session->store($user);
                $session->store($address);

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                self::assertEquals(0, $session->advanced()->getNumberOfRequests());

                $user = $session->include("addressId")->load(User::class, "users/1");

                self::assertEquals(1, $session->advanced()->getNumberOfRequests());

                self::assertNotNull($user);
                self::assertEquals("John", $user->getName());

                $address = $session->load(Address::class, $user->getAddressId());

                self::assertEquals(1, $session->advanced()->getNumberOfRequests());

                self::assertEquals("New York", $address->getCity());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
