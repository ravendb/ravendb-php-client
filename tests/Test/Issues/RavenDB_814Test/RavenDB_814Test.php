<?php

namespace tests\RavenDB\Test\Issues\RavenDB_814Test;

use RavenDB\Documents\DocumentStoreInterface;
use tests\RavenDB\RemoteTestBase;

class RavenDB_814Test extends RemoteTestBase
{
    public function testEmpty_Strings_Can_Be_Used_In_Where_Equals(): void
    {
        $this->assertOnlyCompanyB(fn($query) => $query->whereEquals("country", ""));
    }

    public function testEmpty_Strings_Can_Be_Used_In_Where_In_Once(): void
    {
        $this->assertOnlyCompanyB(fn($query) => $query->whereIn("country", [""]));
    }

    public function testEmpty_Strings_Can_Be_Used_In_Where_In_Twice(): void
    {
        $this->assertOnlyCompanyB(fn($query) => $query->whereIn("country", ["", ""]));
    }

    public function testEmpty_Strings_Can_Be_Used_In_Where_In_Thrice(): void
    {
        $this->assertOnlyCompanyB(fn($query) => $query->whereIn("country", ["", "", ""]));
    }

    public function testEmpty_Strings_Can_Be_Used_In_Where_In_With_Other_Data(): void
    {
        $store = $this->createStoreWithCompanies();
        try {
            $session = $store->openSession();
            try {
                $results = $session->query(Company::class)
                    ->waitForNonStaleResults()
                    ->whereIn("country", ["USA", ""])
                    ->toList();

                $this->assertCount(2, $results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function assertOnlyCompanyB(callable $filter): void
    {
        $store = $this->createStoreWithCompanies();
        try {
            $session = $store->openSession();
            try {
                $results = $filter($session->query(Company::class)->waitForNonStaleResults())->toList();

                $this->assertCount(1, $results);
                $this->assertEquals("B", $results[0]->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function createStoreWithCompanies(): DocumentStoreInterface
    {
        $store = $this->getDocumentStore();

        $session = $store->openSession();
        try {
            foreach (["A" => "USA", "B" => ""] as $name => $country) {
                $company = new Company();
                $company->setName($name);
                $company->setCountry($country);
                $session->store($company);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }

        return $store;
    }
}
