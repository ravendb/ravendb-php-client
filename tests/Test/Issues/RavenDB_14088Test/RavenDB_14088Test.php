<?php

namespace tests\RavenDB\Test\Issues\RavenDB_14088Test;

use tests\RavenDB\Infrastructure\Entity\Company;
use tests\RavenDB\RemoteTestBase;

class RavenDB_14088Test extends RemoteTestBase
{
    public function testNotWithExistsShouldYieldProperRql(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $query = $session->advanced()
                    ->documentQuery(Company::class)
                    ->not()
                    ->whereExists("SomeField")
                    ->toString();

                $this->assertEquals("from 'Companies' where true and not exists(SomeField)", $query);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
