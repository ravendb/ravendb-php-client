<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Commands\Batches\PatchCommandData;
use RavenDB\Documents\Operations\PatchRequest;
use tests\RavenDB\Infrastructure\Entity\Company;
use tests\RavenDB\RemoteTestBase;

class RavenDB_14439Test extends RemoteTestBase
{
    public function testCanGetChangeVectorForPatching(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $company = new Company();
                $company->setName("Oren");
                $session->store($company, "companies/oren");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $patchRequest = new PatchRequest();
                $patchRequest->setScript("this.desc = getMetadata(this)['@change-vector'];");
                $session->advanced()->defer(new PatchCommandData("companies/oren", null, $patchRequest, null));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertNotNull($session->load(Company::class, "companies/oren")->getDesc());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
