<?php

namespace tests\RavenDB\Test\MailingList\_Spokeypokey3Test;

use tests\RavenDB\RemoteTestBase;

class Spokeypokey3Test extends RemoteTestBase
{
    public function testCanDealWithNulls2(): void
    {
        $store = $this->getDocumentStore();
        try {
            $categories = [$this->category("123", "SSN"), $this->category("345", "EIN")];
            $office = new PracticeOffice();
            $office->setName("A St. Office");

            $session = $store->openSession();
            try {
                $session->store(new Provider());
                $session->store($this->provider("2", null, $categories));
                $session->store($this->provider("3", [$office], null));
                $session->store($this->provider("4", [], $categories));
                $session->store($this->provider("5", [], []));
                $session->store($this->provider("6", [$office], $categories));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertCount(5, $session->query(Provider::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("name", "Joe")
                    ->toList());

                $this->assertCount(3, $session->query(Provider::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("name", "Joe")
                    ->andAlso()
                    ->whereEquals("categories[].name", "SSN")
                    ->toList());

                $this->assertCount(1, $session->query(Provider::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("name", "Joe")
                    ->andAlso()
                    ->whereEquals("categories[].name", "SSN")
                    ->andAlso()
                    ->whereEquals("practiceOffices[].name", "A St. Office")
                    ->toList());
            } finally {
                $session->close();
            }

            (new ProviderSearchIndex2())->execute($store);

            $session = $store->openSession();
            try {
                $this->assertCount(5, $session->query(Provider::class, ProviderSearchIndex2::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("name", "Joe")
                    ->toList());

                $this->assertCount(3, $session->query(Provider::class, ProviderSearchIndex2::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("name", "Joe")
                    ->andAlso()
                    ->whereEquals("Categories_Name", "SSN")
                    ->toList());

                $this->assertCount(1, $session->query(Provider::class, ProviderSearchIndex2::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("name", "Joe")
                    ->andAlso()
                    ->whereEquals("Categories_Name", "SSN")
                    ->andAlso()
                    ->whereEquals("PracticeOffices_Name", "A St. Office")
                    ->toList());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function category(string $identifier, string $name): Category
    {
        $category = new Category();
        $category->setIdentifier($identifier);
        $category->setName($name);
        return $category;
    }

    private function provider(string $id, ?array $practiceOffices, ?array $categories): Provider
    {
        $provider = new Provider();
        $provider->setId($id);
        $provider->setName("Joe");
        $provider->setPracticeOffices($practiceOffices);
        $provider->setCategories($categories);
        return $provider;
    }
}
