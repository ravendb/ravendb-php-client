<?php

namespace tests\RavenDB\Test\Issues\RavenDB_17651Test;

use tests\RavenDB\Infrastructure\Entity\Company;
use tests\RavenDB\Infrastructure\Entity\Order;
use tests\RavenDB\RemoteTestBase;

class RavenDB_17651Test extends RemoteTestBase
{
    public function testCan_Use_Any_For_A_CollectionQuery_With_An_Id(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $company = new Company();
                $session->store($company);
                $session->store(new Order());
                $companyId = $company->getId();
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $orders = $session->query(Order::class)
                    ->whereEquals("id", $companyId)
                    ->take(1)
                    ->toList();
                $this->assertEmpty($orders);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
