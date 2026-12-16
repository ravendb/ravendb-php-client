<?php

namespace tests\RavenDB\Test\MailingList\_JohanNilssonTest;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\DocumentStore;
use ReflectionProperty;
use tests\RavenDB\RemoteTestBase;

class JohanNilssonTest extends RemoteTestBase
{
    protected function customizeStore(DocumentStore &$store): void
    {
        $conventions = $store->getConventions();

        $defaultFindIdentityProperty = $conventions->getFindIdentityProperty();
        $conventions->setFindIdentityProperty(
            fn(ReflectionProperty $property) => $property->getDeclaringClass()->implementsInterface(EntityInterface::class)
                ? $property->getName() == "Id2"
                : $defaultFindIdentityProperty($property)
        );

        $conventions->setFindCollectionName(
            fn(string $className) => is_a($className, DomainObjectInterface::class, true)
                ? "domainobjects"
                : DocumentConventions::defaultGetCollectionName($className)
        );
    }

    public function testWithCustomizedTagNameAndIdentityProperty(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $domainObject = new DomainObject();
                $session->store($domainObject);
                $session->store(new DomainObject());
                $session->saveChanges();
                $id = $domainObject->getId2();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $matchingDomainObjects = $session->query(DomainObject::class)
                    ->whereEquals("Id2", $id)
                    ->toList();

                $this->assertCount(1, $matchingDomainObjects);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
