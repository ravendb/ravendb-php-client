<?php

namespace tests\RavenDB\Test\MailingList\_AccountsTest;

use tests\RavenDB\RemoteTestBase;

class AccountsTest extends RemoteTestBase
{
    public function testLoadAccountByTypeContains(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $accounts = $session->query(TestAccount::class)
                    ->containsAny("types", [TestAccountTypes::BankAccount->value])
                    ->toList();

                $this->assertEmpty($accounts);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testLoadAccountByTypeAny(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $account = new TestAccount();
                $account->setName("Test");
                $account->setAccountNumber("Test");
                $account->setTypes([TestAccountTypes::AccountsReceivable->value]);
                $session->store($account);
                $session->saveChanges();

                $accounts = $session->query(TestAccount::class)
                    ->whereEquals("types", TestAccountTypes::BankAccount->value)
                    ->toList();

                $this->assertEmpty($accounts);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
