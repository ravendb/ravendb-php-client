<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Exceptions\Documents\DocumentDoesNotExistException;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_19279Test extends RemoteTestBase
{
    public function testSavingAttachmentInWrongDocumentWhenStoreDocsAndAttachmentInSameRequest(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $users = [];
                foreach (["User 1", "User 2", "User 3"] as $name) {
                    $user = new User();
                    $user->setName($name);
                    $session->store($user, "users/");
                    $users[] = $user;
                }

                $session->advanced()->attachments()->store($users[0], "foo", implode(array_map("chr", [1, 2, 3])));
                $session->advanced()->attachments()->store($users[1], "foo2", implode(array_map("chr", [1, 2, 3, 4])));

                $this->expectException(DocumentDoesNotExistException::class);
                $session->saveChanges();
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
