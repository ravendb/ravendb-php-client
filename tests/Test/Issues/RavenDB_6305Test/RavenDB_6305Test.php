<?php

namespace tests\RavenDB\Test\Issues\RavenDB_6305Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_6305Test extends RemoteTestBase
{
    public function testCanQueryValueObject(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->setFullName(self::fullName("Jerry", "Garcia"));
                $session->store($user);
                $session->saveChanges();

                $results = $session->query(User::class)
                    ->whereEquals("fullName", self::fullName("Jerry", "Garcia"))
                    ->toList();

                $this->assertCount(1, $results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function fullName(string $firstName, string $lastName): FullName
    {
        $fullName = new FullName();
        $fullName->setFirstName($firstName);
        $fullName->setLastName($lastName);
        return $fullName;
    }
}
