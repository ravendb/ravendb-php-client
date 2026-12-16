<?php

namespace tests\RavenDB\Test\Issues\RDoc_76Test;

use RavenDB\Documents\DocumentStore;
use tests\RavenDB\RemoteTestBase;

class RDoc_76Test extends RemoteTestBase
{
    protected function customizeStore(DocumentStore &$store): void
    {
        $store->getConventions()->registerIdConvention(MasterBedroom::class, fn(string $dbName, MasterBedroom $r) => "a/" . $r->getSth());
        $store->getConventions()->registerIdConvention(MasterBedroom::class, fn(string $dbName, MasterBedroom $r) => "mb/" . $r->getSth());
    }

    public function testRegisteringConventionForSameTypeShouldOverrideOldOneAsync(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new MasterBedroom("1"));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->query(MasterBedroom::class)
                    ->waitForNonStaleResults()
                    ->toList();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertNull($session->load(MasterBedroom::class, "a/1"));
                $this->assertNotNull($session->load(MasterBedroom::class, "mb/1"));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
