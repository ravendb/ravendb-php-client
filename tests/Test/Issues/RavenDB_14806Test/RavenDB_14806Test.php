<?php

namespace tests\RavenDB\Test\Issues\RavenDB_14806Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_14806Test extends RemoteTestBase
{
    public function testCanQueryOverReservedPropertieS(): void
    {
        $companyId = "companies/1-A";

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $contractClause = new ContractClause();
                $contractClause->setCompanyId($companyId);
                $session->store($contractClause);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $result = $session->query(ContractClause::class)
                    ->whereEquals("companyId", $companyId)
                    ->orderBy("group")
                    ->orderBy("sortOrder")
                    ->selectFields(ContractClauseListItem::class)
                    ->toList();

                $this->assertCount(1, $result);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanQueryWithGroupOverStaticIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $data = new Data();
                $data->setName("Test");
                $session->store($data);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            (new DataIndex())->execute($store);
            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $results = $session->query(Data::class, DataIndex::class)
                    ->whereEquals("name", "test")
                    ->orderBy("name")
                    ->selectFields(Dto::class)
                    ->take(100)
                    ->toList();

                $this->assertCount(1, $results);
                $this->assertEquals("Test", $results[0]->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
