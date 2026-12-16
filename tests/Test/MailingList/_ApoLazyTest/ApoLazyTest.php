<?php

namespace tests\RavenDB\Test\MailingList\_ApoLazyTest;

use ArrayObject;
use Closure;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Session\BeforeQueryEventArgs;
use RavenDB\Documents\Session\DocumentQueryInterface;
use RavenDB\Documents\Session\DocumentSessionInterface;
use tests\RavenDB\RemoteTestBase;

class ApoLazyTest extends RemoteTestBase
{
    private ?ArrayObject $current = null;

    public function testLazyQueryWhenDefineCallBackShouldExecuteAsItIsInRegularQuery(): void
    {
        $this->assertLazyCallbacksMatchRegularQuery(
            fn(DocumentQueryInterface $query) => $query->toList(),
            fn(DocumentQueryInterface $query) => $query->lazily()->getValue()
        );
    }

    public function testCountLazilyWhenDefineCallBackShouldExecuteAsItIsInRegularQuery(): void
    {
        $this->assertLazyCallbacksMatchRegularQuery(
            fn(DocumentQueryInterface $query) => $query->count(),
            fn(DocumentQueryInterface $query) => $query->countLazily()->getValue()
        );
    }

    private function assertLazyCallbacksMatchRegularQuery(Closure $regular, Closure $lazy): void
    {
        $store = $this->getDocumentStore();
        try {
            $store->addBeforeQueryListener(function ($sender, BeforeQueryEventArgs $event) {
                $this->current->append("SessionOnBeforeQuery");
                $event->getQueryCustomization()->addAfterQueryExecutedListener(fn($result) => $this->current->append("AfterQueryExecuted"));
            });

            $session = $store->openSession();
            try {
                $doc = new TestClass();
                $doc->setId("testid");
                $doc->setValue("test1");
                $session->store($doc);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $regularQuery = $this->runQuery($store, $regular);
            $lazyQuery = $this->runQuery($store, $lazy);

            $this->assertEquals(["SessionOnBeforeQuery", "QueryOnBeforeQuery", "AfterQueryExecuted"], $regularQuery);
            $this->assertEquals($regularQuery, $lazyQuery);
        } finally {
            $store->close();
        }
    }

    private function runQuery(DocumentStoreInterface $store, Closure $execute): array
    {
        $this->current = new ArrayObject();
        $session = $store->openSession();
        try {
            $execute($this->customize($session));
        } finally {
            $session->close();
        }
        return $this->current->getArrayCopy();
    }

    private function customize(DocumentSessionInterface $session): DocumentQueryInterface
    {
        return $session->query(TestClass::class)
            ->addBeforeQueryExecutedListener(fn($indexQuery) => $this->current->append("QueryOnBeforeQuery"));
    }
}
