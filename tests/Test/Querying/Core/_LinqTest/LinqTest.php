<?php

namespace tests\RavenDB\Test\Querying\Core\_LinqTest;

use tests\RavenDB\RemoteTestBase;
use tests\RavenDB\Test\Querying\Core\Entities\Company;
use tests\RavenDB\Test\Querying\Core\Entities\User;

class LinqTest extends RemoteTestBase
{
    public function testCanQueryUsingLinq(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (["User1 name", "User2 name"] as $name) {
                    $user = new User();
                    $user->setName($name);
                    $session->store($user);
                }
                foreach ([123, 12] as $phone) {
                    $company = new Company();
                    $company->setPhone($phone);
                    $session->store($company);
                }
                $session->saveChanges();

                $users = $session->query(User::class)->toList();

                $this->assertCount(2, $users);
                $this->assertEquals("User1 name", $users[0]->getName());
                $this->assertEquals("User2 name", $users[1]->getName());

                $companies = $session->query(Company::class)
                    ->whereGreaterThan("phone", 12)
                    ->toList();

                $this->assertCount(1, $companies);
                $this->assertEquals(123, $companies[0]->getPhone());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
