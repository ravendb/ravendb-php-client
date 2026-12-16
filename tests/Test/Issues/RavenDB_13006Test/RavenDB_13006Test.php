<?php

namespace tests\RavenDB\Test\Issues\RavenDB_13006Test;

use tests\RavenDB\Infrastructure\Entity\Company;
use tests\RavenDB\RemoteTestBase;

class RavenDB_13006Test extends RemoteTestBase
{
    public function testCanUseExact(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new Companies_ByName())->execute($store);

            $session = $store->openSession();
            try {
                $company = new Company();
                $company->setName(" My Company ");
                $session->store($company);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $query = fn() => $session->query(Company::class, Companies_ByName::class);

                $this->assertCount(0, $query()->whereEquals("name", " My Company ")->toList());
                $this->assertCount(1, $query()->whereEquals("name", " My Company ", true)->toList());
                $this->assertCount(0, $query()->whereStartsWith("name", " My Company")->toList());
                $this->assertCount(1, $query()->whereStartsWith("name", " My Company", true)->toList());
                $this->assertCount(0, $query()->whereEndsWith("name", "My Company ")->toList());
                $this->assertCount(1, $query()->whereEndsWith("name", "My Company ", true)->toList());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
