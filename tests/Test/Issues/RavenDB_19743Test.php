<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\Configuration\ClientConfiguration;
use RavenDB\Documents\Operations\Configuration\PutClientConfigurationOperation;
use RavenDB\Exceptions\Documents\Session\NonUniqueObjectException;
use tests\RavenDB\Infrastructure\Orders\Company;
use tests\RavenDB\RemoteTestBase;

class RavenDB_19743Test extends RemoteTestBase
{
    public function testDisabledConfigurationBaseCase(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->putDisabledClientConfiguration($store, "!");

            $this->storeCompanies($store, "company|");

            $this->assertIdsStartWith($store, "company/");
        } finally {
            $store->close();
        }
    }

    public function testDisabledConfigurationDefaultChangeTryToCreateDataWithDisabledSignShouldThrow(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->putDisabledClientConfiguration($store, "!");

            $this->expectException(NonUniqueObjectException::class);

            $this->storeCompanies($store, "companies!");
        } finally {
            $store->close();
        }
    }

    private function putDisabledClientConfiguration(DocumentStoreInterface $store, string $identityPartsSeparator): void
    {
        $configuration = new ClientConfiguration();
        $configuration->setIdentityPartsSeparator($identityPartsSeparator);
        $configuration->setDisabled(true);

        $store->maintenance()->send(new PutClientConfigurationOperation($configuration));
    }

    private function storeCompanies(DocumentStoreInterface $store, string $id): void
    {
        $session = $store->openSession();
        try {
            for ($i = 0; $i < 10; $i++) {
                $company = new Company();
                $company->setId($id);
                $session->store($company);
                $session->saveChanges();
            }
        } finally {
            $session->close();
        }
    }

    private function assertIdsStartWith(DocumentStoreInterface $store, string $prefix): void
    {
        $session = $store->openSession();
        try {
            $companies = $session->advanced()->loadStartingWith(Company::class, "company");

            $this->assertCount(10, $companies);
            foreach ($companies as $company) {
                $this->assertStringStartsWith($prefix, $company->getId());
            }
        } finally {
            $session->close();
        }
    }
}
