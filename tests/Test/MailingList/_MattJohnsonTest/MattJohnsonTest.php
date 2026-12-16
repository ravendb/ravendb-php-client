<?php

namespace tests\RavenDB\Test\MailingList\_MattJohnsonTest;

use RavenDB\Documents\Session\OrderingType;
use tests\RavenDB\RemoteTestBase;

class MattJohnsonTest extends RemoteTestBase
{
    public function testShouldSortProperly(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach ([1, 3, 10] as $value) {
                    $foo = new Foo();
                    $foo->setDecimal($value);
                    $foo->setDouble($value);
                    $foo->setInteger($value);
                    $session->store($foo);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $query1 = $session->query(Foo::class)->orderBy("decimal", OrderingType::double())->toList();
                $query2 = $session->query(Foo::class)->orderBy("double", OrderingType::double())->toList();
                $query3 = $session->query(Foo::class)->orderBy("integer", OrderingType::long())->toList();

                foreach ([$query1, $query2, $query3] as $query) {
                    $this->assertTrue($query[0]->getDecimal() <= $query[1]->getDecimal() && $query[1]->getDecimal() <= $query[2]->getDecimal());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
