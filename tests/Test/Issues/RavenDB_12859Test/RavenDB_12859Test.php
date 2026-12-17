<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12859Test;

use Closure;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Queries\ProjectionBehavior;
use RavenDB\Documents\Session\DocumentSessionInterface;
use RavenDB\Exceptions\InvalidQueryException;
use tests\RavenDB\RemoteTestBase;

class RavenDB_12859Test extends RemoteTestBase
{
    public function testCan_Use_Projection_Behavior_Query(): void
    {
        $this->assertProjectionBehaviors(
            fn(DocumentSessionInterface $session, string $className) => $session->query($className, Companies_ByName::class)->noCaching(),
            ClassWithNameAndFax::class,
            ClassWithNameAndExtraField::class
        );
    }

    public function testCan_Use_Projection_Behavior_DocumentQuery(): void
    {
        $this->assertProjectionBehaviors(
            fn(DocumentSessionInterface $session, string $className) => $session->advanced()->documentQuery($className, Companies_ByName::class)->noCaching(),
            ClassWithNameAndFax::class,
            ClassWithNameAndExtraField::class
        );
    }

    public function testCan_Use_Projection_Behavior_Query_JavaScript(): void
    {
        $store = $this->getStoreWithCompany();
        try {
            $session = $store->openSession();
            try {
                $name = fn(?ProjectionBehavior $behavior) => $this->rawFirst($session, ClassWithName::class, "from index 'Companies/ByName' as c select { name : c.name }", $behavior)->getName();

                $this->assertEquals("HR_Stored", $name(null));
                $this->assertEquals("HR_Stored", $name(ProjectionBehavior::default()));
                $this->assertEquals("HR_Stored", $name(ProjectionBehavior::fromIndex()));
                $this->assertEquals("HR_Stored", $name(ProjectionBehavior::fromIndexOrThrow()));
                $this->assertEquals("HR", $name(ProjectionBehavior::fromDocument()));
                $this->assertEquals("HR", $name(ProjectionBehavior::fromDocumentOrThrow()));

                $fax = fn(?ProjectionBehavior $behavior) => $this->rawFirst($session, ClassWithFax::class, "from index 'Companies/ByName' as c select { fax : c.fax }", $behavior)->getFax();

                $this->assertEquals("123", $fax(null));
                $this->assertEquals("123", $fax(ProjectionBehavior::default()));
                $this->assertNull($fax(ProjectionBehavior::fromIndex()));
                $this->assertThrowsInvalidQuery(fn() => $fax(ProjectionBehavior::fromIndexOrThrow()));
                $this->assertEquals("123", $fax(ProjectionBehavior::fromDocument()));
                $this->assertThrowsInvalidQuery(fn() => $this->rawFirst($session, Company_WithExtraField::class,
                    "from index 'Companies/ByName' as c select { extraField : c.extraField }", ProjectionBehavior::fromDocumentOrThrow()));

                $values = fn(?ProjectionBehavior $behavior) => $this->rawFirst($session, ClassWithNameAndFax::class, "from index 'Companies/ByName' as c select { name : c.name, fax: c.fax }", $behavior);

                $this->assertNameAndFax("HR_Stored", "123", $values(null));
                $this->assertNameAndFax("HR_Stored", "123", $values(ProjectionBehavior::default()));
                $this->assertNameAndFax("HR_Stored", null, $values(ProjectionBehavior::fromIndex()));
                $this->assertThrowsInvalidQuery(fn() => $values(ProjectionBehavior::fromIndexOrThrow()));
                $this->assertNameAndFax("HR", "123", $values(ProjectionBehavior::fromDocument()));
                $this->assertThrowsInvalidQuery(fn() => $this->rawFirst($session, Company_WithExtraField::class,
                    "from index 'Companies/ByName' as c select { name : c.name, extraField: c.extraField }", ProjectionBehavior::fromDocumentOrThrow()));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function assertProjectionBehaviors(Closure $query, string $nameAndFaxClass, string $nameAndExtraFieldClass): void
    {
        $store = $this->getStoreWithCompany();
        try {
            $session = $store->openSession();
            try {
                $field = fn(string $className, string $field, ?ProjectionBehavior $behavior) => $behavior === null
                    ? $query($session, $className)->selectFields(null, $field)->firstOrDefault()
                    : $query($session, $className)->selectFields(null, $behavior, $field)->firstOrDefault();

                $this->assertEquals("HR_Stored", $field(Company::class, "name", null));
                $this->assertEquals("HR_Stored", $field(Company::class, "name", ProjectionBehavior::default()));
                $this->assertEquals("HR_Stored", $field(Company::class, "name", ProjectionBehavior::fromIndex()));
                $this->assertEquals("HR_Stored", $field(Company::class, "name", ProjectionBehavior::fromIndexOrThrow()));
                $this->assertEquals("HR", $field(Company::class, "name", ProjectionBehavior::fromDocument()));
                $this->assertEquals("HR", $field(Company::class, "name", ProjectionBehavior::fromDocumentOrThrow()));

                $this->assertEquals("123", $field(Company::class, "fax", null));
                $this->assertEquals("123", $field(Company::class, "fax", ProjectionBehavior::default()));
                $this->assertNull($field(Company::class, "fax", ProjectionBehavior::fromIndex()));
                $this->assertThrowsInvalidQuery(fn() => $field(Company::class, "fax", ProjectionBehavior::fromIndexOrThrow()));
                $this->assertEquals("123", $field(Company::class, "fax", ProjectionBehavior::fromDocument()));
                $this->assertThrowsInvalidQuery(fn() => $field(Company_WithExtraField::class, "extraField", ProjectionBehavior::fromDocumentOrThrow()));

                $values = fn(string $className, string $projectionClass, ?ProjectionBehavior $behavior) => $behavior === null
                    ? $query($session, $className)->selectFields($projectionClass)->firstOrDefault()
                    : $query($session, $className)->selectFields($projectionClass, $behavior)->firstOrDefault();

                $this->assertNameAndFax("HR_Stored", "123", $values(Company::class, $nameAndFaxClass, null));
                $this->assertNameAndFax("HR_Stored", "123", $values(Company::class, $nameAndFaxClass, ProjectionBehavior::default()));
                $this->assertNameAndFax("HR_Stored", null, $values(Company::class, $nameAndFaxClass, ProjectionBehavior::fromIndex()));
                $this->assertThrowsInvalidQuery(fn() => $values(Company::class, $nameAndFaxClass, ProjectionBehavior::fromIndexOrThrow()));
                $this->assertNameAndFax("HR", "123", $values(Company::class, $nameAndFaxClass, ProjectionBehavior::fromDocument()));
                $this->assertThrowsInvalidQuery(fn() => $values(Company_WithExtraField::class, $nameAndExtraFieldClass, ProjectionBehavior::fromDocumentOrThrow()));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function rawFirst(DocumentSessionInterface $session, string $className, string $rql, ?ProjectionBehavior $behavior): mixed
    {
        $query = $session->advanced()->rawQuery($className, $rql)->noCaching();
        if ($behavior !== null) {
            $query = $query->projection($behavior);
        }
        return $query->firstOrDefault();
    }

    private function assertNameAndFax(string $expectedName, ?string $expectedFax, ?ClassWithNameAndFax $values): void
    {
        $this->assertNotNull($values);
        $this->assertEquals($expectedName, $values->getName());
        $this->assertEquals($expectedFax, $values->getFax());
    }

    private function assertThrowsInvalidQuery(Closure $action): void
    {
        try {
            $action();
            $this->fail("Expected InvalidQueryException");
        } catch (InvalidQueryException) {
        }
    }

    private function getStoreWithCompany(): DocumentStoreInterface
    {
        $store = $this->getDocumentStore();

        (new Companies_ByName())->execute($store);

        $session = $store->openSession();
        try {
            $company = new Company();
            $company->setName("HR");
            $company->setFax("123");
            $session->store($company);
            $session->saveChanges();
        } finally {
            $session->close();
        }

        $this->waitForIndexing($store);

        return $store;
    }
}
