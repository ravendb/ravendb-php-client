<?php

namespace tests\RavenDB\Test\Issues\RavenDB_14109Test;

use tests\RavenDB\Infrastructure\Entity\Company;
use tests\RavenDB\RemoteTestBase;

class RavenDB_14109Test extends RemoteTestBase
{
    public function testQueryStatsShouldBeFilledBeforeCallingMoveNext(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new Company());
                $session->store(new Company());
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $stats = null;
                $results = $session->advanced()->stream($session->query(Company::class), $stats);

                $this->assertEquals(2, $stats->getTotalResults());
                $this->assertEquals($stats->getTotalResults(), iterator_count($results));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
