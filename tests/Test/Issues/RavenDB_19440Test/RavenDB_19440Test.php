<?php

namespace tests\RavenDB\Test\Issues\RavenDB_19440Test;

use Closure;
use RavenDB\Exceptions\IllegalStateException;
use tests\RavenDB\RemoteTestBase;

class RavenDB_19440Test extends RemoteTestBase
{
    public function testQueryWillThrowWhenPerformingSelectAfterProjectInto(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $data = new Data();
                $data->setName("Test");
                $session->store($data);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            (new DataIndex())->execute($store);
            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $query = $session->query(Data::class, DataIndex::class)
                    ->selectFields(Dto::class);

                $this->assertProjectionIsAlreadyDone(fn() => $query->selectFields(Dto::class)->toString());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testQueryWillThrowWhenTwoProjectionsAreIncludedInQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $query = $session->query(DtoExt::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("secondName", "kaszebe")
                    ->selectFields(Dto2Ext::class);

                $this->assertProjectionIsAlreadyDone(fn() => $query->selectFields(DtoExt::class)->toString());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function assertProjectionIsAlreadyDone(Closure $action): void
    {
        try {
            $action();
            $this->fail("Expected IllegalStateException");
        } catch (IllegalStateException $exception) {
            $this->assertStringContainsString("Projection is already done. You should not project your result twice.", $exception->getMessage());
        }
    }
}
