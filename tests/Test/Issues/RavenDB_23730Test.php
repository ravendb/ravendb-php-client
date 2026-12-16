<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Operations\Revisions\DeleteRevisionsOperation;
use RavenDB\Documents\Session\DocumentSessionInterface;
use RavenDB\Json\MetadataAsDictionary;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_23730Test extends RemoteTestBase
{
    public function testCanRecreateForceCreatedRevision(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user1 = new User();
                $user1->setName("Shahar_old");
                $session->store($user1, "Users/1-A");
                $session->saveChanges();

                $session->advanced()->revisions()->forceRevisionCreationFor("Users/1-A");
                $session->saveChanges();

                $revisions = self::revisionsCvs($session, "Users/1-A");
                $this->assertCount(1, $revisions);
            } finally {
                $session->close();
            }

            $store->maintenance()->send(new DeleteRevisionsOperation("Users/1-A", true, revisionsChangeVectors: $revisions));

            $session = $store->openSession();
            try {
                $this->assertEmpty(self::revisionsCvs($session, "Users/1-A"));

                $session->advanced()->revisions()->forceRevisionCreationFor("Users/1-A");
                $session->saveChanges();

                $doc = $session->load(User::class, "Users/1-A");
                $changeVector = $session->advanced()->getChangeVectorFor($doc);

                $revisions3 = self::revisionsCvs($session, "Users/1-A");
                $this->assertCount(1, $revisions3);
                $this->assertEquals($changeVector, $revisions3[0]);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function revisionsCvs(DocumentSessionInterface $session, string $id): array
    {
        return array_map(
            fn(MetadataAsDictionary $metadata) => $metadata->getString('@change-vector'),
            $session->advanced()->revisions()->getMetadataFor($id)
        );
    }
}
