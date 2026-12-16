<?php

namespace tests\RavenDB\Test\Issues;

use tests\RavenDB\Infrastructure\Entity\Contact;
use tests\RavenDB\RemoteTestBase;

class RavenDB_13983Test extends RemoteTestBase
{
    public function testSaveChangesShouldNotThrow(): void
    {
        $store = $this->getDocumentStore();
        try {
            $ids = [];

            $session = $store->openSession();
            try {
                for ($i = 0; $i < 2; $i++) {
                    $contact = new Contact();
                    $contact->setFirstName((string)$i);
                    $session->store($contact, "Contact/" . $i);
                    $ids[] = "Contact/" . $i;

                    $session->advanced()->attachments()->store($contact, "initialAttachment", implode(array_map("chr", [1, 3, 3, $i])));
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertCount(2, $session->query(Contact::class)->toList());

                foreach ($ids as $index => $id) {
                    $session->advanced()->attachments()->store($id, "newAttachment", implode(array_map("chr", [228, $index])));
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                foreach ($ids as $id) {
                    $this->assertTrue($session->advanced()->attachments()->exists($id, "newAttachment"));
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
