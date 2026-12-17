<?php

namespace tests\RavenDB\Test\Querying\Core\_ProjectionsTest;

use tests\RavenDB\RemoteTestBase;
use tests\RavenDB\Test\Querying\Core\Entities\Company;

class ProjectionsTest extends RemoteTestBase
{
    public function testBasicProjections(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $company1 = new Company();
                $company1->setName("Some Company 1");
                $company1->setAddress1("Address1");
                $company2 = new Company();
                $company2->setName("Some Company 2");
                $company2->setAddress2("Address2");
                $company3 = new Company();
                $company3->setName("ASome Company 3");
                $company3->setAddress3("Address3");
                $session->store($company1);
                $session->store($company2);
                $session->store($company3);
                $session->saveChanges();

                $companyNames = $session->query(Company::class)
                    ->whereStartsWith("name", "Some")
                    ->selectFields(null, "name")
                    ->toList();

                $this->assertEquals(["Some Company 1", "Some Company 2"], $companyNames);

                $companies = $session->query(Company::class)
                    ->whereStartsWith("name", "Some")
                    ->selectFields(Company::class, "name")
                    ->toList();

                $this->assertCount(2, $companies);
                $this->assertNull($companies[0]->getAddress1());
                $this->assertEquals("Some Company 1", $companies[0]->getName());
                $this->assertNull($companies[1]->getAddress2());
                $this->assertEquals("Some Company 2", $companies[1]->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
