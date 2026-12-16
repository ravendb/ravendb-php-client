<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Operations\CollectionStatistics;
use RavenDB\Documents\Operations\GetCollectionStatisticsOperation;
use RavenDB\Utils\DateUtils;
use tests\RavenDB\Infrastructure\Entity\Address;
use tests\RavenDB\Infrastructure\Entity\Company;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_23754Test extends RemoteTestBase
{
    public function testGetCollectionStatsTests(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (["users/1" => "user1", "users/2" => "user2", "users/3" => "user3"] as $id => $name) {
                    $user = new User();
                    $user->setName($name);
                    $session->store($user, $id);
                }
                foreach (["com/1" => "com1", "com/2" => "com2"] as $id => $name) {
                    $company = new Company();
                    $company->setName($name);
                    $session->store($company, $id);
                }
                $address = new Address();
                $address->setCity("city1");
                $session->store($address, "add/1");

                $session->saveChanges();

                $session->advanced()->revisions()->forceRevisionCreationFor("users/1");
                $session->advanced()->revisions()->forceRevisionCreationFor("com/1");

                $session->delete("users/3");

                $session->advanced()->attachments()->store("users/1", "hello.txt", "hello");

                $session->countersFor("users/1")->increment("likes", 5);
                $session->countersFor("com/1")->increment("views", 10);

                $tsTime = DateUtils::now();
                $ts = $session->timeSeriesFor("users/1", "heartrate");
                $ts->append($tsTime, 72, "wrist");
                $session->saveChanges();

                $ts->delete(DateUtils::addMinutes($tsTime, -5), DateUtils::addMinutes($tsTime, -1));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            /** @var CollectionStatistics $collectionStats */
            $collectionStats = $store->maintenance()->send(new GetCollectionStatisticsOperation());

            $this->assertCount(3, $collectionStats->getCollections());
            $this->assertEquals(5, $collectionStats->getCountOfDocuments());
            $this->assertEquals(0, $collectionStats->getCountOfConflicts());
        } finally {
            $store->close();
        }
    }
}
