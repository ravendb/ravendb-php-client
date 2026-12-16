<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Commands\Batches\PatchCommandData;
use RavenDB\Documents\Operations\PatchRequest;
use tests\RavenDB\Infrastructure\Entity\Company;
use tests\RavenDB\RemoteTestBase;

class RavenDB_13891Test extends RemoteTestBase
{
    public function testPatchedDocumentShouldBeReplaced(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $companyId = null;
                for ($i = 1; $i < 3; $i++) {
                    $company = new Company();
                    $company->setEmail("company" . $i . "@example.com");
                    $session->store($company);
                    $companyId = $company->getId();
                }
                $session->saveChanges();

                $patchRequest = new PatchRequest();
                $patchRequest->setScript("this.name = 'aaa';");
                $session->advanced()->defer(new PatchCommandData($companyId, null, $patchRequest, null));

                $company1 = $session->load(Company::class, $companyId);
                $this->assertEmpty($company1->getName());

                $session->saveChanges();

                $company2 = $session->load(Company::class, $companyId);
                $this->assertSame($company1, $company2);
                $this->assertEquals("aaa", $company2->getName());
                $this->assertEquals("company2@example.com", $company2->getEmail());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
