<?php

namespace tests\RavenDB\Test\Server\Documents\Queries\Dynamic\Map;

use RavenDB\Documents\Session\DocumentSessionInterface;
use tests\RavenDB\Infrastructure\Entity\Address;
use tests\RavenDB\Infrastructure\Entity\Company;
use tests\RavenDB\Infrastructure\Entity\CompanyType;
use tests\RavenDB\Infrastructure\Entity\Order;
use tests\RavenDB\Infrastructure\Entity\OrderLine;
use tests\RavenDB\Infrastructure\Entity\OrderLineList;
use tests\RavenDB\RemoteTestBase;

class DynamicQueriesEnumsNestedFieldsAndCollectionsTest extends RemoteTestBase
{
    public function testQueryOnEnum(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (["companies/1" => CompanyType::private(), "companies/2" => CompanyType::public(), "companies/3" => CompanyType::private()] as $id => $type) {
                    $company = new Company();
                    $company->setType($type);
                    $session->store($company, $id);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $privateCompanies = $session->query(Company::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("type", CompanyType::private())
                    ->toList();

                $this->assertIds(["companies/1", "companies/3"], $privateCompanies);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testQueryOnNestedField(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (["orders/1" => "Torun", "orders/2" => "Gdansk", "orders/3" => "Torun"] as $id => $city) {
                    $address = new Address();
                    $address->setCity($city);
                    $order = new Order();
                    $order->setShipTo($address);
                    $session->store($order, $id);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $orders = $session->query(Order::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("shipTo.city", "Torun")
                    ->toList();

                $this->assertIds(["orders/1", "orders/3"], $orders);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testQueryOnCollection(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $this->storeOrder($session, "orders/1", [$this->line("Keyboard"), $this->line(null, 12)]);
                $this->storeOrder($session, "orders/2", [$this->line("Microphone"), $this->line(null, 10)]);
                $this->storeOrder($session, "orders/3", [$this->line("Mouse"), $this->line("Keyboard"), $this->line(null, 9)]);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $orders = $session->query(Order::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("lines[].productName", "Keyboard")
                    ->toList();

                $this->assertIds(["orders/1", "orders/3"], $orders);

                $orders = $session->query(Order::class)
                    ->waitForNonStaleResults()
                    ->whereGreaterThanOrEqual("lines[].pricePerUnit", 10)
                    ->toList();

                $this->assertIds(["orders/1", "orders/2"], $orders);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function line(?string $productName, ?float $pricePerUnit = null): OrderLine
    {
        $line = new OrderLine();
        $line->setProductName($productName);
        $line->setPricePerUnit($pricePerUnit);
        return $line;
    }

    private function storeOrder(DocumentSessionInterface $session, string $id, array $lines): void
    {
        $order = new Order();
        $order->setLines(OrderLineList::fromArray($lines));
        $session->store($order, $id);
    }

    private function assertIds(array $expected, array $entities): void
    {
        $ids = array_map(fn($entity) => $entity->getId(), $entities);
        sort($ids);
        $this->assertEquals($expected, $ids);
    }
}
