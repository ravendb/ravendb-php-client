<?php

namespace tests\RavenDB\Test\Querying\Core\_MoreLikeThisTest;

use RavenDB\Documents\Queries\MoreLikeThis\MoreLikeThisOptions;
use tests\RavenDB\RemoteTestBase;
use tests\RavenDB\Test\Querying\Core\Entities\Address;
use tests\RavenDB\Test\Querying\Core\Entities\User;
use tests\RavenDB\Test\Querying\Core\Entities\Users_ByName_WithoutBoosting;

class MoreLikeThisTest extends RemoteTestBase
{
    public function testCanUseMoreLikeThisWithIncludes(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new Users_ByName_WithoutBoosting())->execute($store);

            $session = $store->openSession();
            try {
                foreach ([1 => "John", 2 => "John Doe"] as $i => $name) {
                    $user = new User();
                    $user->setId("users/" . $i);
                    $user->setAddressId("addresses/" . $i);
                    $user->setName($name);
                    $session->store($user);
                }
                foreach ([1 => ["New York", "USA"], 2 => ["New York2", "USA2"]] as $i => [$city, $country]) {
                    $address = new Address();
                    $address->setId("addresses/" . $i);
                    $address->setCity($city);
                    $address->setCountry($country);
                    $session->store($address);
                }
                $session->saveChanges();

                $this->waitForIndexing($store);

                $options = new MoreLikeThisOptions();
                $options->setMinimumDocumentFrequency(1);
                $options->setMinimumTermFrequency(0);

                $list = $session->query(User::class, Users_ByName_WithoutBoosting::class)
                    ->include("addressId")
                    ->moreLikeThis(fn($f) => $f->usingDocument(fn($x) => $x->whereEquals("id()", "users/1"))->withOptions($options))
                    ->toList();

                $this->assertCount(1, $list);
                $this->assertEquals("John Doe", $list[0]->getName());

                $address = $session->load(Address::class, $list[0]->getAddressId());
                $this->assertEquals("USA2", $address->getCountry());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
