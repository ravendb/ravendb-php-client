<?php

namespace tests\RavenDB\Test\Querying\Core\_SortingTest;

use tests\RavenDB\RemoteTestBase;
use tests\RavenDB\Test\Querying\Core\Entities\Company;

class SortingTest extends RemoteTestBase
{
    public function testBasicSorting(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (["0Sort", "Sort1", "Sort2"] as $name) {
                    $company = new Company();
                    $company->setName($name);
                    $session->store($company);
                }
                $session->saveChanges();

                $companies = $session->query(Company::class)
                    ->orderBy("name")
                    ->toList();

                $this->assertEquals(["0Sort", "Sort1", "Sort2"], array_map(fn(Company $c) => $c->getName(), $companies));

                $companies = $session->query(Company::class)
                    ->orderByDescending("name")
                    ->toList();

                $this->assertEquals(["Sort2", "Sort1", "0Sort"], array_map(fn(Company $c) => $c->getName(), $companies));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
