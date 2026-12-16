<?php

namespace tests\RavenDB\Test\MailingList\_BenjaminTest;

use tests\RavenDB\RemoteTestBase;

class BenjaminTest extends RemoteTestBase
{
    public function testCanProjectNestedObjects(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $face = new PersonFace();
                $face->setColor("Green");

                $person = new Person();
                $person->setFace($face);

                $session->store($person);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $faces = $session->query(Person::class)
                    ->waitForNonStaleResults()
                    ->selectFields(null, "face")
                    ->toList();

                $this->assertEquals("Green", $faces[0]["color"]);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
