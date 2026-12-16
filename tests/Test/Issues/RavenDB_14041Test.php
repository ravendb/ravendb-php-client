<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Commands\Batches\PutAttachmentCommandData;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_14041Test extends RemoteTestBase
{
    public function testCanUpdateAttachmentUsingPutAttachmentCommandDataWithExpectedChangeVector(): void
    {
        $documentId = "cats/1-A";
        $name = "bruhhh";
        $contentType = "stuff";
        $updatedContent = implode(array_map("chr", [6, 7, 8, 9, 10]));

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new User(), $documentId);
                $session->advanced()->attachments()->store($documentId, $name, implode(array_map("chr", [1, 2, 3, 4, 5])), $contentType);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $attachment = $session->advanced()->attachments()->get($documentId, $name);

                $session->advanced()->defer(new PutAttachmentCommandData($documentId, $name, $updatedContent, $contentType, $attachment->getDetails()->getChangeVector()));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertEquals($updatedContent, $session->advanced()->attachments()->get($documentId, $name)->getData());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
