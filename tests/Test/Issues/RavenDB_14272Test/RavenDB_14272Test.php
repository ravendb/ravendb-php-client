<?php

namespace tests\RavenDB\Test\Issues\RavenDB_14272Test;

use RavenDB\Documents\DocumentStore;
use RavenDB\Documents\Queries\QueryData;
use tests\RavenDB\RemoteTestBase;

class RavenDB_14272Test extends RemoteTestBase
{
    public function testSelect_Fields1(): void
    {
        $store = $this->getDocumentStore();
        try {
            $userTalk = $this->saveUserTalk($store);

            $session = $store->openSession();
            try {
                /** @var array<TalkUserIds> $result */
                $result = $session->query(get_class($userTalk))
                        ->selectFields(TalkUserIds::class)
                        ->toList();

                $this->assertCount(1, $result);

                $this->assertCount(2, $result[0]->getUserDefs());

                foreach ($result[0]->getUserDefs() as $key => $userDef) {
                    $this->assertArrayHasKey($key, $userTalk->getUserDefs());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testSelect_Fields2(): void
    {
        $store = $this->getDocumentStore();
        try {
            $userTalk = $this->saveUserTalk($store);

            $session = $store->openSession();
            try {
                /** @var array<TalkUserIds> $result */
                $result = $session->query(get_class($userTalk))
                    ->selectFields(TalkUserIds::class, "userDefs")
                    ->toList();

                $this->assertCount(1, $result);

                $this->assertCount(2, $result[0]->getUserDefs());

                foreach ($result[0]->getUserDefs() as $key => $userDef) {
                    $this->assertArrayHasKey($key, $userTalk->getUserDefs());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testSelect_Fields3(): void
    {
        $store = $this->getDocumentStore();
        try {
            $userTalk = $this->saveUserTalk($store);

            $session = $store->openSession();
            try {
                $queryData = new QueryData(["userDefs"], ["userDefs"]);

                /** @var array<TalkUserIds> $result */
                $result = $session->query(get_class($userTalk))
                    ->selectFields(TalkUserIds::class, $queryData)
                    ->toList();

                $this->assertCount(1, $result);

                $this->assertCount(2, $result[0]->getUserDefs());

                foreach ($result[0]->getUserDefs() as $key => $userDef) {
                    $this->assertArrayHasKey($key, $userTalk->getUserDefs());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testSelect_Fields4(): void
    {
        $store = $this->getDocumentStore();
        try {
            $userTalk = $this->saveUserTalk($store);

            $session = $store->openSession();
            try {
                /** @var array<TalkUserIds> $result */
                $result = $session->query(get_class($userTalk))
                    ->selectFields(null, "name")
                    ->toList();

                $this->assertCount(1, $result);
                $this->assertEquals($userTalk->getName(), $result[0]);

            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testProjection_With_A_Single_Primitive_Field(): void
    {
        $store = $this->getDocumentStore();
        try {
            $userTalk = $this->saveUserTalk($store);

            $session = $store->openSession();
            try {
                $result = $session->query(UserTalk::class)
                    ->selectFields(null, "name")
                    ->toList();

                $this->assertCount(1, $result);
                $this->assertEquals($userTalk->getName(), $result[0]);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testProjection_With_A_Single_Field(): void
    {
        $store = $this->getDocumentStore();
        try {
            $userTalk = $this->saveUserTalk($store);

            $session = $store->openSession();
            try {
                $result = $session->query(UserTalk::class)
                    ->selectFields(null, "userDefs")
                    ->toList();

                $this->assertCount(1, $result);
                $this->assertEquals(array_keys($userTalk->getUserDefs()->getArrayCopy()), array_keys($result[0]));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testProject_Into(): void
    {
        $store = $this->getDocumentStore();
        try {
            $userTalk = $this->saveUserTalk($store);

            $session = $store->openSession();
            try {
                /** @var array<TalkUserIds> $result */
                $result = $session->query(UserTalk::class)
                    ->selectFields(TalkUserIds::class)
                    ->toList();

                $this->assertCount(1, $result);
                $this->assertCount(2, $result[0]->getUserDefs());
                $this->assertEquals(array_keys($userTalk->getUserDefs()->getArrayCopy()), array_keys($result[0]->getUserDefs()->getArrayCopy()));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testStreaming_Query_Projection(): void
    {
        $this->assertStreamedProjections(fn($session) => $session->query(UserTalk::class)
            ->selectFields(TalkUserIds::class));
    }

    public function testStreaming_Document_Query_Projection(): void
    {
        $this->assertStreamedProjections(fn($session) => $session->advanced()->documentQuery(UserTalk::class)
            ->selectFields(TalkUserIds::class, 'userDefs'));
    }

    private function assertStreamedProjections(callable $createQuery): void
    {
        $store = $this->getDocumentStore();
        try {
            $userTalk = $this->saveUserTalk($store);

            $session = $store->openSession();
            try {
                $count = 0;
                foreach ($session->advanced()->stream($createQuery($session)) as $result) {
                    /** @var TalkUserIds $projection */
                    $projection = $result->getDocument();

                    $this->assertNotNull($projection);
                    $this->assertNotNull($projection->getUserDefs());
                    $this->assertCount(2, $projection->getUserDefs());
                    $this->assertEquals(
                        array_keys($userTalk->getUserDefs()->getArrayCopy()),
                        array_keys($projection->getUserDefs()->getArrayCopy())
                    );
                    $count++;
                }
                $this->assertEquals(1, $count);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function saveUserTalk(DocumentStore $store): UserTalk
    {
        $userTalk = new UserTalk();

        $userDefs = new TalkUserDefArray();
        $userDefs->offsetSet("test1", new TalkUserDef());
        $userDefs->offsetSet("test2", new TalkUserDef());

        $userTalk->setUserDefs($userDefs);
        $userTalk->setName("Grisha");

        $session = $store->openSession();
        try {
            $session->store($userTalk);
            $session->saveChanges();
        } finally {
            $session->close();
        }

        return $userTalk;
    }
}
