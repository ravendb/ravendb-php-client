<?php

namespace tests\RavenDB\Test\Issues\RavenDB_9624Test;

use RavenDB\Documents\Queries\QueryData;
use tests\RavenDB\Infrastructure\Entity\Order;
use tests\RavenDB\RemoteTestBase;

class RavenDB_9624Test extends RemoteTestBase
{
    public function testCan_Use_RQL_Reserved_Words_As_Projections_Names(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $order = new Order();
                $order->setCompany("companies/1-A");
                $order->setEmployee("employees/1-A");
                $session->store($order);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $query = $session->query(Order::class)
                    ->selectFields(LoadIncludeProjection::class, new QueryData(["company", "employee"], ["'load'", "'include'"]));

                $this->assertEquals("from 'Orders' select company as 'load', employee as 'include'", $query->toString());

                $result = $query->toList();

                $this->assertEquals("companies/1-A", $result[0]->getLoad());
                $this->assertEquals("employees/1-A", $result[0]->getInclude());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
