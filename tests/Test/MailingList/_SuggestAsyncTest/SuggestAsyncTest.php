<?php

namespace tests\RavenDB\Test\MailingList\_SuggestAsyncTest;

use RavenDB\Documents\Queries\Suggestions\SuggestionBuilder;
use tests\RavenDB\RemoteTestBase;

class SuggestAsyncTest extends RemoteTestBase
{
    public function testDoWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new People_ByName())->execute($store);

            $session = $store->openSession();
            try {
                foreach (["Jack" => 20, "Steve" => 74, "Martin" => 34, "George" => 12] as $name => $age) {
                    $person = new Person();
                    $person->setName($name);
                    $person->setAge($age);
                    $session->store($person);
                }
                $session->saveChanges();

                $suggestions = $session->query(Person::class, People_ByName::class)
                    ->suggestUsing(fn(SuggestionBuilder $x) => $x->byField("name", "martin"))
                    ->execute();

                $this->assertArrayHasKey("name", $suggestions);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
