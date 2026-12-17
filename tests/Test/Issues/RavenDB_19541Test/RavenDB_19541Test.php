<?php

namespace tests\RavenDB\Test\Issues\RavenDB_19541Test;

use Closure;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Session\DocumentQueryInterface;
use RavenDB\Documents\Session\DocumentSessionInterface;
use RavenDB\Exceptions\IllegalStateException;
use tests\RavenDB\RemoteTestBase;

class RavenDB_19541Test extends RemoteTestBase
{
    public function testCanProjectIntoKnownMemberAfterProjectInfo(): void
    {
        $store = $this->getDocumentStoreWithDocuments();
        try {
            $session = $store->openSession();
            try {
                $projectIntoQuery = $this->getProjectIntoQuery($session);

                $this->assertProjectionIsAlreadyDone(fn() => $projectIntoQuery->selectFields(MemberInitProjection::class));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testDocumentQueryProjectionWithMultipleSelects(): void
    {
        $store = $this->getDocumentStoreWithDocuments();
        try {
            $session = $store->openSession();
            try {
                $projectIntoQuery = $session->advanced()->documentQuery(FullData::class, CapsLockIndex::class)
                    ->whereEquals("firstName", "maciej")
                    ->selectFields(ProjectionInto::class);

                $this->assertEquals(
                    "from index 'CapsLockIndex' where firstName = \$p0 select firstName, lastNameName, age, favoriteFood, props",
                    $projectIntoQuery->toString()
                );

                $this->assertProjectionIsAlreadyDone(fn() => $projectIntoQuery->selectFields(MemberInitProjection::class));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanMaterializeTwiceTheSameQueryButCannotChangeSelectAfterFirstMaterialization(): void
    {
        $store = $this->getDocumentStoreWithDocuments();
        try {
            $session = $store->openSession();
            try {
                $query = $session->query(FullData::class, CapsLockIndex::class)
                    ->whereLessThan("age", 5)
                    ->selectFields(PersonData::class);

                $this->assertCount(1, $query->toList());
                $this->assertCount(1, $query->toList());
                $this->assertCount(1, $query->toArray());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function getProjectIntoQuery(DocumentSessionInterface $session): DocumentQueryInterface
    {
        $projectIntoQuery = $session->query(FullData::class, CapsLockIndex::class)
            ->whereEquals("firstName", "maciej")
            ->selectFields(ProjectionInto::class);

        $this->assertEquals(
            "from index 'CapsLockIndex' where firstName = \$p0 select firstName, lastNameName, age, favoriteFood, props",
            $projectIntoQuery->toString()
        );

        return $projectIntoQuery;
    }

    private function assertProjectionIsAlreadyDone(Closure $action): void
    {
        try {
            $action();
            $this->fail("Expected IllegalStateException");
        } catch (IllegalStateException $exception) {
            $this->assertStringContainsString("Projection is already done. You should not project your result twice.", $exception->getMessage());
        }
    }

    private function getDocumentStoreWithDocuments(): DocumentStoreInterface
    {
        $store = $this->getDocumentStore();

        $session = $store->openSession();
        try {
            $session->store(self::fullData("Maciej", "John", 123, "Zylc", "Torun", "Szeroka", ["nested" => 1]));
            $session->store(self::fullData("John", "Book", 99, "Burger", "New York", "French street", null));
            $session->saveChanges();
        } finally {
            $session->close();
        }

        (new CapsLockIndex())->execute($store);
        $this->waitForIndexing($store);

        return $store;
    }

    private static function fullData(string $firstName, string $lastName, int $age, string $favoriteFood, string $city, string $street, ?array $props): FullData
    {
        $data = new FullData();
        $data->setFirstName($firstName);
        $data->setLastName($lastName);
        $data->setAge($age);
        $data->setFavoriteFood($favoriteFood);
        $data->setCity($city);
        $data->setStreet($street);
        $data->setProps($props);
        return $data;
    }
}
