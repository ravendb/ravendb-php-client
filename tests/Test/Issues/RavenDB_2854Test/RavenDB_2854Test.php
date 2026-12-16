<?php

namespace tests\RavenDB\Test\Issues\RavenDB_2854Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_2854Test extends RemoteTestBase
{
    public function testCanGetCountWithoutGettingAllTheData(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $count = $session->query(Dog::class)
                    ->whereEquals("cute", true)
                    ->count();

                $this->assertEquals(0, $count);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanGetCountWithoutGettingAllTheDataLazy(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $countCute = $session->query(Dog::class)->whereEquals("cute", true)->countLazily();
                $countNotCute = $session->query(Dog::class)->whereEquals("cute", false)->countLazily();

                $this->assertEquals(0, $countNotCute->getValue());
                $this->assertEquals(0, $countCute->getValue());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
