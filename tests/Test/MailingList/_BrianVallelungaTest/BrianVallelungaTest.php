<?php

namespace tests\RavenDB\Test\MailingList\_BrianVallelungaTest;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Queries\QueryData;
use tests\RavenDB\RemoteTestBase;

class BrianVallelungaTest extends RemoteTestBase
{
    public function testCanProjectAndSort(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeAccount($store);

            $session = $store->openSession();
            try {
                $results = $session->query(Account::class)
                    ->waitForNonStaleResults()
                    ->orderBy("profile.name")
                    ->selectFields(AccountProjection::class, self::projection())
                    ->toList();

                $this->assertEquals("Red", $results[0]->getFavoriteColor());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanSort(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeAccount($store);

            $session = $store->openSession();
            try {
                $results = $session->query(Account::class)
                    ->waitForNonStaleResults()
                    ->selectFields(AccountProjection::class, self::projection())
                    ->toList();

                $this->assertEquals("Red", $results[0]->getFavoriteColor());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function projection(): QueryData
    {
        return new QueryData(["id", "profile.name", "profile.favoriteColor"], ["id", "name", "favoriteColor"]);
    }

    private function storeAccount(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            $profile = new Profile();
            $profile->setFavoriteColor("Red");
            $profile->setName("Yo");

            $account = new Account();
            $account->setProfile($profile);

            $session->store($account);
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
