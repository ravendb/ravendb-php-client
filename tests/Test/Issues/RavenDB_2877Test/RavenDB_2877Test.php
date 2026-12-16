<?php

namespace tests\RavenDB\Test\Issues\RavenDB_2877Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_2877Test extends RemoteTestBase
{
    public function testCanHandleHandleLongUrl(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new PersonsIndex())->execute($store);

            $session = $store->openSession();
            try {
                $person = new Person();
                $person->name = 'John';
                for ($i = 1; $i <= 20; $i++) {
                    $office = new Office();
                    $office->facilityName = 'Main Offices';
                    $office->officeNumber = $i;
                    $session->store($office, 'office/' . $i);
                    $person->offices[] = 'office/' . $i;
                }
                $session->store($person, 'person/1');
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->query(Person::class, PersonsIndex::class)->waitForNonStaleResults()->toList();
                $session->query(Person::class, PersonsIndex::class)->whereEquals('name', 'John')->firstOrDefault();
                $session->query(Person::class, PersonsIndex::class)->include('offices')->toList();

                $all = $session->advanced()->stream($session->query(Person::class, PersonsIndex::class));
                $this->assertEquals('John', $all->current()->getDocument()->name);

                $filtered = $session->advanced()->stream($session->query(Person::class, PersonsIndex::class)->whereEquals('name', 'John'));
                $this->assertEquals('John', $filtered->current()->getDocument()->name);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
