<?php

namespace tests\RavenDB\Test\Bugs\_QueryingOnEqualToNullTest;

use RavenDB\Documents\DocumentStoreInterface;
use tests\RavenDB\RemoteTestBase;

class QueryingOnEqualToNullTest extends RemoteTestBase
{
    public function testQueryingOnEqNull(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeCompany($store);

            $session = $store->openSession();
            try {
                $actual = $session->query(Company::class)
                    ->whereEquals("name", null)
                    ->count();

                $this->assertEquals(1, $actual);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testQueryingOnEqNotNull(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeCompany($store);

            $session = $store->openSession();
            try {
                $actual = $session->query(Company::class)
                    ->whereNotEquals("id", "companies/1-A")
                    ->count();

                $this->assertEquals(0, $actual);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storeCompany(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            $company = new Company();
            $company->setPhone(1);
            $company->setType("Public");
            $session->store($company);
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
