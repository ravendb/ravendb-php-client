<?php

namespace tests\RavenDB\Test\Querying\Linq\_InTest;

use tests\RavenDB\RemoteTestBase;

class InTest extends RemoteTestBase
{
    private const USER_ID = 'dc89a428-7eb2-428c-bc97-99763db25f9a';

    public function testWithNotEmptyObjectsArray(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new SearchableElements())->execute($store);

            $session = $store->openSession();
            try {
                $count = $session->query(SearchableElement::class, SearchableElements::class)
                    ->whereIn('permittedUsers', [self::USER_ID])
                    ->count();
                $this->assertEquals(0, $count);

                $indexQuery = $session->query(SearchableElement::class, SearchableElements::class)
                    ->whereIn('permittedUsers', [self::USER_ID])
                    ->getIndexQuery();
                $this->assertEquals("from index 'SearchableElements' where permittedUsers in (\$p0)", $indexQuery->getQuery());
                $this->assertContains(self::USER_ID, $indexQuery->getQueryParameters()['p0']);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanQueryEvilDashStrings(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new SearchableElements())->execute($store);

            $session = $store->openSession();
            try {
                $names = ['a-A 1', ' -', '- '];
                foreach ($names as $i => $name) {
                    $user = new User();
                    $user->setName($name);
                    $session->store($user, 'users/' . ($i + 1));
                }
                $session->saveChanges();

                $users = $session->query(User::class)
                    ->whereIn('name', $names)
                    ->toList();
                $this->assertCount(3, $users);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testWithEmptyObjectsArray(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new SearchableElements())->execute($store);

            $session = $store->openSession();
            try {
                $count = $session->query(SearchableElement::class, SearchableElements::class)
                    ->whereIn('permittedUsers', [])
                    ->count();
                $this->assertEquals(0, $count);

                $indexQuery = $session->query(SearchableElement::class, SearchableElements::class)
                    ->whereIn('permittedUsers', [])
                    ->getIndexQuery();
                $this->assertEquals("from index 'SearchableElements' where permittedUsers in (\$p0)", $indexQuery->getQuery());
                $this->assertEmpty($indexQuery->getQueryParameters()['p0']);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
