<?php

namespace tests\RavenDB\Test\MailingList\_RandomTest;

use tests\RavenDB\RemoteTestBase;

class RandomTest extends RemoteTestBase
{
    public function testCanSortRandomly(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                for ($i = 0; $i < 10; $i++) {
                    $user = new User();
                    $user->setAge($i);
                    $session->store($user);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $agesForSeed = function (string $seed) use ($session): array {
                    $users = $session->query(User::class)
                        ->waitForNonStaleResults()
                        ->randomOrdering($seed)
                        ->toList();

                    return array_map(fn(User $user) => $user->getAge(), $users);
                };

                $this->assertNotEquals($agesForSeed("seed1"), $agesForSeed("seed2"));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
