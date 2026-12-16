<?php

namespace tests\RavenDB\Test\Issues;

use DateTime;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\Revisions\DeleteRevisionsOperation;
use RavenDB\Documents\Session\DocumentSessionInterface;
use RavenDB\Json\MetadataAsDictionary;
use tests\RavenDB\Infrastructure\Entity\Company;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_17494Test extends RemoteTestBase
{
    public function testDeleteRevisionsManuallyEP(): void
    {
        $store = $this->getDocumentStore();
        try {
            $user1 = self::user("Users/1-A", "Shahar1");
            $user2 = self::user("Users/2-B", "Shahar2");
            $company1 = self::company("Companies/1-A", "Shahar1");
            $company2 = self::company("Companies/2-B", "Shahar2");
            $company3 = self::company("Companies/3-C", "Shahar3");
            $ids = [$user1->getId(), $user2->getId(), $company1->getId(), $company2->getId(), $company3->getId()];

            $session = $store->openSession();
            try {
                foreach ([$user1, $user2, $company1, $company2, $company3] as $entity) {
                    $session->store($entity);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }
            self::forceRevisions($store, $ids);

            $from = null;
            $to = null;
            for ($i = 0; $i < 10; $i++) {
                $session = $store->openSession();
                try {
                    $session->load(User::class, $user1->getId())->setName("Shahar1_" . $i);
                    $session->load(User::class, $user2->getId())->setName("Shahar2_" . $i);
                    $session->load(Company::class, $company1->getId())->setName("RavenDB1_" . $i);
                    $session->load(Company::class, $company2->getId())->setName("RavenDB2_" . $i);
                    $session->load(Company::class, $company3->getId())->setName("RavenDB3_" . $i);

                    if ($i == 9) {
                        $to = new DateTime();
                    }
                    $session->saveChanges();
                } finally {
                    $session->close();
                }
                self::forceRevisions($store, $ids);

                if ($i == 5) {
                    $from = new DateTime();
                }
            }

            $session = $store->openSession();
            try {
                foreach ($ids as $id) {
                    $this->assertEquals(11, $session->advanced()->revisions()->getCountFor($id));
                }

                $u1RevisionsCvs = self::revisionsCvs($session, $user1->getId());
                $user1RevisionsToDelete = [$u1RevisionsCvs[6], $u1RevisionsCvs[5], $u1RevisionsCvs[7]];
            } finally {
                $session->close();
            }

            $result = $store->maintenance()->send(new DeleteRevisionsOperation($user1->getId(), true, revisionsChangeVectors: $user1RevisionsToDelete));
            $this->assertEquals(3, $result->getTotalDeletes());

            $result2 = $store->maintenance()->send(new DeleteRevisionsOperation($company1->getId(), true));
            $this->assertEquals(11, $result2->getTotalDeletes());

            $result3 = $store->maintenance()->send(new DeleteRevisionsOperation($company2->getId(), true, $from, $to));
            $this->assertEquals(3, $result3->getTotalDeletes());

            $session = $store->openSession();
            try {
                $this->assertEquals(11 - 3, $session->advanced()->revisions()->getCountFor($user1->getId()));
                $this->assertEquals(11, $session->advanced()->revisions()->getCountFor($user2->getId()));
                $this->assertEquals(0, $session->advanced()->revisions()->getCountFor($company1->getId()));
                $this->assertEquals(11 - 3, $session->advanced()->revisions()->getCountFor($company2->getId()));
                $this->assertEquals(11, $session->advanced()->revisions()->getCountFor($company3->getId()));

                $notDeletedRevisions = array_intersect(self::revisionsCvs($session, $user1->getId()), $user1RevisionsToDelete);
                $this->assertEmpty($notDeletedRevisions, implode(',', $notDeletedRevisions));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testDeleteRevisionsManuallyEpMultipleIDs(): void
    {
        $store = $this->getDocumentStore();
        try {
            $updatesPerCompany = [
                "Companies/1-A" => 3,
                "Companies/2-B" => 11,
                "Companies/3-C" => 7,
                "Companies/4-C" => 11,
            ];
            $ids = array_keys($updatesPerCompany);

            $session = $store->openSession();
            try {
                foreach ($ids as $id) {
                    $session->store(self::company($id, "RavenDB_0"));
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }
            self::forceRevisions($store, $ids);

            foreach ($updatesPerCompany as $id => $updates) {
                for ($i = 1; $i <= $updates; $i++) {
                    $session = $store->openSession();
                    try {
                        $session->load(Company::class, $id)->setName("RavenDB_" . $i);
                        $session->saveChanges();
                    } finally {
                        $session->close();
                    }
                    self::forceRevisions($store, [$id]);
                }
            }

            $session = $store->openSession();
            try {
                $this->assertEquals(4, $session->advanced()->revisions()->getCountFor("Companies/1-A"));
                $this->assertEquals(12, $session->advanced()->revisions()->getCountFor("Companies/2-B"));
                $this->assertEquals(8, $session->advanced()->revisions()->getCountFor("Companies/3-C"));
                $this->assertEquals(12, $session->advanced()->revisions()->getCountFor("Companies/4-C"));
            } finally {
                $session->close();
            }

            $result = $store->maintenance()->send(new DeleteRevisionsOperation($ids, true));
            $this->assertEquals(4 + 12 + 8 + 12, $result->getTotalDeletes());

            $session = $store->openSession();
            try {
                foreach ($ids as $id) {
                    $this->assertEquals(0, $session->advanced()->revisions()->getCountFor($id));
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function forceRevisions(DocumentStoreInterface $store, array $ids): void
    {
        $session = $store->openSession();
        try {
            foreach ($ids as $id) {
                $session->advanced()->revisions()->forceRevisionCreationFor($id);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private static function revisionsCvs(DocumentSessionInterface $session, string $id): array
    {
        return array_map(
            fn(MetadataAsDictionary $metadata) => $metadata->getString('@change-vector'),
            $session->advanced()->revisions()->getMetadataFor($id)
        );
    }

    private static function user(string $id, string $name): User
    {
        $user = new User();
        $user->setId($id);
        $user->setName($name);
        return $user;
    }

    private static function company(string $id, string $name): Company
    {
        $company = new Company();
        $company->setId($id);
        $company->setName($name);
        return $company;
    }
}
