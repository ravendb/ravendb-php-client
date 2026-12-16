<?php

namespace tests\RavenDB\Test\MailingList\_Troy2Test;

use RavenDB\Documents\Session\QueryStatistics;
use tests\RavenDB\RemoteTestBase;

class Troy2Test extends RemoteTestBase
{
    public function testUsingDefaultFieldWithSelectFieldsFails(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new TesterSearch())->execute($store);

            $session = $store->openSession();
            try {
                foreach ([1, 2] as $i) {
                    $tester = new Tester();
                    $tester->setFirstName("FirstName " . $i);
                    $tester->setLastName("LastName " . $i);
                    $tester->setEmail("email" . $i . "@test.com");
                    $tester->setPassword("test" . $i);
                    $session->store($tester);
                }
                $session->saveChanges();

                $stats = new QueryStatistics();
                $session->advanced()->documentQuery(Tester::class, TesterSearch::class)
                    ->waitForNonStaleResults()
                    ->statistics($stats)
                    ->openSubclause()
                    ->whereLucene("Query", "FirstName*")
                    ->closeSubclause()
                    ->andAlso()
                    ->whereEquals("email", "email1@test.com")
                    ->orderBy("Query")
                    ->orderBy("lastName")
                    ->skip(0)
                    ->take(10)
                    ->toList();

                $this->assertEquals(1, $stats->getTotalResults());

                $stats = new QueryStatistics();
                $session->advanced()->documentQuery(Tester::class, TesterSearch::class)
                    ->waitForNonStaleResults()
                    ->statistics($stats)
                    ->openSubclause()
                    ->whereLucene("Query", "FirstName*")
                    ->closeSubclause()
                    ->andAlso()
                    ->whereEquals("email", "email1@test.com")
                    ->orderBy("Query")
                    ->orderBy("lastName")
                    ->selectFields(PasswordOnly::class)
                    ->skip(0)
                    ->take(10)
                    ->toList();

                $this->assertEquals(1, $stats->getTotalResults());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
