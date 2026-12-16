<?php

namespace tests\RavenDB\Test\Issues\RavenDB_20990Test;

use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Exceptions\IllegalStateException;
use tests\RavenDB\Infrastructure\Orders\Employee;
use tests\RavenDB\RemoteTestBase;

class RavenDB_20990Test extends RemoteTestBase
{
    public function testCannotSearchWithNegativeProximity(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $this->expectException(IllegalArgumentException::class);
                $this->expectExceptionMessage("Proximity distance must be a number greater than or equal to 0");

                $session->advanced()->documentQuery(Employee::class)
                    ->search("notes", "fluent french")
                    ->proximity(-1)
                    ->toList();
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCannotUseProximityAfterWhereClause(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $this->expectException(IllegalStateException::class);
                $this->expectExceptionMessage("Proximity can only be used right after Search clause");

                $session->advanced()->documentQuery(Employee::class)
                    ->whereEquals("notes", "fluent french")
                    ->proximity(1)
                    ->toList();
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
