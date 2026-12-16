<?php

namespace tests\RavenDB\Test\MailingList\_QueryNotAnyTest;

use tests\RavenDB\RemoteTestBase;

class QueryNotAnyTest extends RemoteTestBase
{
    public function testQueryNotAnyWithEnumComparison(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new Users_ByRoles())->execute($store);

            $session = $store->openSession();
            try {
                $rolesById = [
                    "1" => [UserType::Contract, UserType::Developer],
                    "2" => [UserType::Permanent, UserType::Developer],
                    "3" => [UserType::SeniorDeveloper, UserType::Manager],
                    "4" => [UserType::Contract, UserType::SeniorDeveloper],
                    "5" => [UserType::Permanent, UserType::Manager],
                    "6" => [UserType::Contract, UserType::Developer],
                ];

                foreach ($rolesById as $id => $types) {
                    $user = new User();
                    $user->setId(strval($id));
                    $user->setRoles(array_map(function (UserType $type) {
                        $role = new Role();
                        $role->setType($type);
                        return $role;
                    }, $types));
                    $session->store($user);
                }
                $session->saveChanges();

                $nonContractEmployees = $session->query(User::class, Users_ByRoles::class)
                    ->waitForNonStaleResults()
                    ->whereNotEquals("RoleType", UserType::Contract)
                    ->toList();

                $this->assertCount(3, $nonContractEmployees);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
