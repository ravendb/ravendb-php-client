<?php

namespace tests\RavenDB\Test\MailingList\_HenrikTest;

use tests\RavenDB\RemoteTestBase;

class HenrikTest extends RemoteTestBase
{
    public function testDifferentWaysOfLoadingSameProjectionShouldGiveEquivalentResults(): void
    {
        $companyId = "companies/89-A";

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $company = new Company();
                $company->setId($companyId);
                $company->setExternalId("WHITC");
                $company->setName("White Clover Markets");
                $company->setPhone("(206) 555-4112");
                $company->setFax("(206) 555-4115");
                $session->store($company);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $companyProjectedFromQuery = $session->query(Company::class)
                    ->whereEquals("id", $companyId)
                    ->selectFields(CompanyProjection::class, "name")
                    ->singleOrDefault();

                $companyProjectionLoaded = $session->load(CompanyProjection::class, $companyId);

                $companyProjectedOnServer = $session->query(Company::class)
                    ->whereEquals("id", $companyId)
                    ->selectFields(CompanyProjection::class)
                    ->singleOrDefault();

                $this->assertNotNull($companyProjectedFromQuery);
                $this->assertNotNull($companyProjectionLoaded);
                $this->assertNotNull($companyProjectedOnServer);

                $this->assertEquals("White Clover Markets", $companyProjectedFromQuery->getName());
                $this->assertEquals($companyProjectedFromQuery->getName(), $companyProjectionLoaded->getName());
                $this->assertEquals($companyProjectedFromQuery->getName(), $companyProjectedOnServer->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
