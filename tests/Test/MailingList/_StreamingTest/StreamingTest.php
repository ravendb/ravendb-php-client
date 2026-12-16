<?php

namespace tests\RavenDB\Test\MailingList\_StreamingTest;

use tests\RavenDB\RemoteTestBase;

class StreamingTest extends RemoteTestBase
{
    public function testCanGetUsingLuceneSelectFields(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new UserIndex())->execute($store);

            $session = $store->openSession();
            try {
                for ($i = 0; $i < 10; $i++) {
                    $user = new UserFull();
                    $user->setName("Name " . $i);
                    $user->setDescription("Description " . $i);
                    $session->store($user);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $results = $session->advanced()->documentQuery(UserFull::class, UserIndex::class)
                    ->selectFields(UserLightweight::class)
                    ->toList();

                $this->assertCount(10, $results);
                $this->assertContainsOnlyInstancesOf(UserLightweight::class, $results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
