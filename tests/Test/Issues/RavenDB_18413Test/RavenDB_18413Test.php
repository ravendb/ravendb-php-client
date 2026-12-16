<?php

namespace tests\RavenDB\Test\Issues\RavenDB_18413Test;

use RavenDB\Documents\Queries\Timings\QueryTimings;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_18413Test extends RemoteTestBase
{
    public function testToQueryableTimings(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $timings = new QueryTimings();
                $session->advanced()->documentQuery(User::class)
                    ->timings($timings)
                    ->toList();

                $this->assertNotNull($timings->getTimings());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testToQueryableTimingsOutTimings(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $timings = new QueryTimings();
                $timings2 = new QueryTimings();
                $session->advanced()->documentQuery(User::class)
                    ->timings($timings2)
                    ->timings($timings)
                    ->toList();

                $this->assertNotNull($timings->getTimings());
                $this->assertSame($timings, $timings2);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
