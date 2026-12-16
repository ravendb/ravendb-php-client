<?php

namespace tests\RavenDB\Test\Bugs\_WithAsTest;

use tests\RavenDB\RemoteTestBase;

class WithAsTest extends RemoteTestBase
{
    public function testWillAutomaticallyGenerateSelect(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->setAge(15);
                $user->setEmail("ayende");
                $session->store($user);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                /** @var AgeAndEmail[] $array */
                $array = $session->query(User::class)
                    ->waitForNonStaleResults()
                    ->selectFields(AgeAndEmail::class)
                    ->toArray();

                $this->assertCount(1, $array);
                $this->assertEquals(15, $array[0]->getAge());
                $this->assertEquals("ayende", $array[0]->getEmail());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
