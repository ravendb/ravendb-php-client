<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Commands\PutDocumentCommand;
use RavenDB\Documents\DocumentStoreInterface;
use tests\RavenDB\Infrastructure\Entity\Company;
use tests\RavenDB\Infrastructure\Entity\Order;
use tests\RavenDB\RemoteTestBase;

class RavenDB_1279Test extends RemoteTestBase
{
    private function storeCompanyWithoutClrTypeAndOrder(DocumentStoreInterface $store): void
    {
        $store->getRequestExecutor()->execute(new PutDocumentCommand("companies/1", null, ["Name" => "HR"]));

        $session = $store->openSession();
        try {
            $order = new Order();
            $order->setCompany("companies/1");
            $session->store($order);
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    public function testCanLoadWithoutClrType(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeCompanyWithoutClrTypeAndOrder($store);

            $session = $store->openSession();
            try {
                $company = $session->load(Company::class, "companies/1");
                $this->assertEquals("HR", $company->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanIncludeWithoutClrType(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeCompanyWithoutClrTypeAndOrder($store);

            $session = $store->openSession();
            try {
                $order = $session->include("company")->load(Order::class, "orders/1-A");
                $company = $session->load(Company::class, $order->getCompany());

                $this->assertEquals("HR", $company->getName());
                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
