<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Operations\Attachments\PutAttachmentOperation;
use RavenDB\Exceptions\RavenException;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_13163Test extends RemoteTestBase
{
    private const MAX_ID_SIZE = 512;

    public function testShouldThrowOnAttachmentNameTooBig(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new User(), "users/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->expectException(RavenException::class);
            $store->operations()->send(new PutAttachmentOperation("users/1", str_repeat("z", self::MAX_ID_SIZE + 1), implode(array_map("chr", [1, 2, 3]))));
        } finally {
            $store->close();
        }
    }
}
