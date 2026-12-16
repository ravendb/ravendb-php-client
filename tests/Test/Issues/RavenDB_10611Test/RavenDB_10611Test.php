<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10611Test;

use RavenDB\Documents\Queries\QueryData;
use RavenDB\Documents\Session\DocumentQueryInterface;
use RavenDB\Documents\Session\DocumentSessionInterface;
use tests\RavenDB\Infrastructure\Orders\Address;
use tests\RavenDB\Infrastructure\Orders\Order;
use tests\RavenDB\RemoteTestBase;

class RavenDB_10611Test extends RemoteTestBase
{
    public function testDistinctCountShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (["Poland", "USA", "Poland"] as $country) {
                    $address = new Address();
                    $address->setCountry($country);
                    $order = new Order();
                    $order->setShipTo($address);
                    $session->store($order);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $countries = self::distinctCountries($session)->toList();
                $count = self::distinctCountries($session)->count();

                $this->assertCount(2, $countries);
                $this->assertEquals(count($countries), $count);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function distinctCountries(DocumentSessionInterface $session): DocumentQueryInterface
    {
        return $session->query(Order::class)
            ->waitForNonStaleResults()
            ->orderBy("shipTo.country")
            ->selectFields(Address::class, new QueryData(["shipTo.country"], ["country"]))
            ->distinct();
    }
}
