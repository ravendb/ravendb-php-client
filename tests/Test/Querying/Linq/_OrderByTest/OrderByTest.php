<?php

namespace tests\RavenDB\Test\Querying\Linq\_OrderByTest;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Session\OrderingType;
use tests\RavenDB\RemoteTestBase;

class OrderByTest extends RemoteTestBase
{
    public function testCanDescOrderByAProjection(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeSections($store, range(0, 9));

            $session = $store->openSession();
            try {
                $lastPosition = $session->query(Section::class)
                    ->waitForNonStaleResults()
                    ->orderByDescending('position', OrderingType::long())
                    ->selectFields(null, 'position')
                    ->firstOrDefault();

                $this->assertEquals(9, $lastPosition);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanAscOrderByAProjection(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeSections($store, range(5, 9));
            $this->storeSections($store, range(4, 0));

            $session = $store->openSession();
            try {
                $firstPosition = $session->query(Section::class)
                    ->waitForNonStaleResults()
                    ->orderBy('position', OrderingType::long())
                    ->selectFields(null, 'position')
                    ->firstOrDefault();

                $this->assertEquals(0, $firstPosition);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storeSections(DocumentStoreInterface $store, array $positions): void
    {
        $session = $store->openSession();
        try {
            foreach ($positions as $position) {
                $section = new Section();
                $section->setPosition($position);
                $section->setName('Position: ' . $position);
                $session->store($section);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
