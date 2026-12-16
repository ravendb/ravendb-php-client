<?php

namespace tests\RavenDB\Test\Issues\RavenDB_19533Test;

use tests\RavenDB\Infrastructure\Entity\Address;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_19533Test extends RemoteTestBase
{
    public function testCanGetStreamStatsCorrectlyWithRelatedDocsProjection(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                for ($i = 0; $i < 200; $i++) {
                    $address = new Address();
                    $address->setCity('London');
                    $address->setCountry('UK');
                    $address->setStreet('xxx');
                    $session->store($address);

                    $user = new User();
                    $user->setAddressId($address->getId());
                    $session->store($user);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $query = $session->advanced()->rawQuery(
                    ProjectedClass::class,
                    'from Users as u load u.addressId as a select { user: u, address: a }'
                );

                $stats = null;
                $session->advanced()->stream($query, $stats);

                $this->assertEquals(200, $stats->getTotalResults());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
