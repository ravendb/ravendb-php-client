<?php

namespace tests\RavenDB\Test\MailingList\_InQueriesTest;

use tests\RavenDB\RemoteTestBase;

class InQueriesTest extends RemoteTestBase
{
    public function testWhenQueryContainsQuestionMark(): void
    {
        $this->assertCountryFoundByIn("Asia?", ["Asia?", "Israel*"]);
    }

    public function testWhenQueryContainsOneElement(): void
    {
        $this->assertCountryFoundByIn("Asia", ["Asia"]);
    }

    public function testWhenElementcontainsCommas(): void
    {
        $this->assertCountryFoundByIn("Asia,Japan", ["Asia,Japan"]);
    }

    public function testWhenElementContainsCommasInMiddleOfList(): void
    {
        $this->assertCountryFoundByIn("Asia,Japan", ["Korea", "Asia,Japan", "China"]);
    }

    public function testWhenElementcontainsCommasInMiddleOfListWithWhiteSpaceBeforeTheComma(): void
    {
        $this->assertCountryFoundByIn("Asia ,Japan", ["Korea", "Asia ,Japan", "China"]);
    }

    private function assertCountryFoundByIn(string $country, array $values): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->setCountry($country);
                $session->store($user);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $collection = $session->query(User::class)
                    ->whereIn("country", $values)
                    ->toList();

                $this->assertNotEmpty($collection);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
