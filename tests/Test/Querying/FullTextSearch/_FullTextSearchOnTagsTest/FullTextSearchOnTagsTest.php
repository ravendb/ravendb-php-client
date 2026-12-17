<?php

namespace tests\RavenDB\Test\Querying\FullTextSearch\_FullTextSearchOnTagsTest;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Operations\Indexes\PutIndexesOperation;
use RavenDB\Documents\Queries\Query;
use RavenDB\Documents\Session\DocumentQueryInterface;
use tests\RavenDB\RemoteTestBase;

class FullTextSearchOnTagsTest extends RemoteTestBase
{
    private function putTestIndex(DocumentStoreInterface $store, string $map): void
    {
        $indexDefinition = new IndexDefinition();
        $indexDefinition->setName("test");
        $indexDefinition->setMaps([$map]);

        $store->maintenance()->send(new PutIndexesOperation($indexDefinition));
    }

    private function storeImages(DocumentStoreInterface $store, Image ...$images): void
    {
        $session = $store->openSession();
        try {
            foreach ($images as $image) {
                $session->store($image);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private static function image(?string $name, array $tags = [], ?array $users = null, ?string $id = null): Image
    {
        $image = new Image();
        $image->setId($id);
        $image->setName($name);
        $image->setTags($tags);
        $image->setUsers($users);
        return $image;
    }

    private function assertQuery(string $expectedRql, array $expectedParameters, DocumentQueryInterface $query): void
    {
        $this->assertEquals($expectedRql, $query->toString());
        $this->assertEquals($expectedParameters, $query->getIndexQuery()->getQueryParameters()->getArrayCopy());
    }

    public function testCanSearchUsingPhraseAndOrderBy(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeImages(
                $store,
                self::image("B", ["cats", "animal", "feline"]),
                self::image("A", ["cats", "animal", "feline"])
            );

            $this->putTestIndex($store, "from doc in docs.Images select new { doc.tags, doc.name }");

            $session = $store->openSession();
            try {
                $images = $session->query(Image::class, Query::index("test"))
                    ->waitForNonStaleResults()
                    ->orderBy("name")
                    ->search("tags", "i love cats")
                    ->toList();

                $this->assertNotEmpty($images);
                $this->assertEquals("images/2-A", $images[0]->getId());
                $this->assertEquals("images/1-A", $images[1]->getId());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testSearchCanUseAnd2(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $query = $session->query(Image::class, Query::index("test"))
                    ->whereEquals("name", "User")
                    ->andAlso()
                    ->search("tags", "i love cats");

                $this->assertQuery(
                    "from index 'test' where name = \$p0 and search(tags, \$p1)",
                    ["p0" => "User", "p1" => "i love cats"],
                    $query
                );
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testSearchCanUseAnd(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $query = $session->query(Image::class, Query::index("test"))
                    ->search("tags", "i love cats")
                    ->andAlso()
                    ->whereEquals("name", "User");

                $this->assertQuery(
                    "from index 'test' where search(tags, \$p0) and name = \$p1",
                    ["p0" => "i love cats", "p1" => "User"],
                    $query
                );
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testSearchCanUseOr(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $query = $session->query(Image::class, Query::index("test"))
                    ->search("tags", "i love cats")
                    ->orElse()
                    ->whereEquals("name", "User");

                $this->assertQuery(
                    "from index 'test' where search(tags, \$p0) or name = \$p1",
                    ["p0" => "i love cats", "p1" => "User"],
                    $query
                );
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testSearchWillUseGuessByDefault(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $query = $session->query(Image::class, Query::index("test"))
                    ->search("tags", "i love cats")
                    ->search("users", "i love cats")
                    ->andAlso(true)
                    ->whereEquals("name", "User");

                $this->assertQuery(
                    "from index 'test' where (search(tags, \$p0) or search(users, \$p1)) and name = \$p2",
                    ["p0" => "i love cats", "p1" => "i love cats", "p2" => "User"],
                    $query
                );
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testActuallySearchWithAndAndNot(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeImages(
                $store,
                self::image("User", ["cats"]),
                self::image("User", ["dogs"])
            );

            $session = $store->openSession();
            try {
                $query = $session->query(Image::class)
                    ->waitForNonStaleResults()
                    ->not()
                    ->search("tags", "i love cats")
                    ->andAlso()
                    ->whereEquals("name", "User");

                $this->assertQuery(
                    "from 'Images' where exists(tags) and not search(tags, \$p0) and name = \$p1",
                    ["p0" => "i love cats", "p1" => "User"],
                    $query
                );

                $this->assertEquals(1, $query->count());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testSearchCanUseNot(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $query = $session->query(Image::class, Query::index("test"))
                    ->not()
                    ->search("tags", "i love cats")
                    ->orElse()
                    ->whereEquals("name", "User");

                $this->assertQuery(
                    "from index 'test' where exists(tags) and not search(tags, \$p0) or name = \$p1",
                    ["p0" => "i love cats", "p1" => "User"],
                    $query
                );
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testSearchCanUseNotAndAnd(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $query = $session->query(Image::class, Query::index("test"))
                    ->not()
                    ->search("tags", "i love cats")
                    ->andAlso()
                    ->whereEquals("name", "User");

                $this->assertQuery(
                    "from index 'test' where exists(tags) and not search(tags, \$p0) and name = \$p1",
                    ["p0" => "i love cats", "p1" => "User"],
                    $query
                );
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testBoostingSearches(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->putTestIndex($store, "from doc in docs.Images select new { doc.tags }");

            $this->storeImages(
                $store,
                self::image(null, ["cats", "animal", "feline"]),
                self::image(null, ["dogs", "animal", "canine"]),
                self::image(null, ["bugs", "resolving", "tricky"])
            );

            $session = $store->openSession();
            try {
                $query = $session->query(Image::class, Query::index("test"))
                    ->waitForNonStaleResults()
                    ->search("tags", "i love cats")->boost(3)
                    ->search("tags", "i love bugs")->boost(20)
                    ->search("tags", "canine love")->boost(13);

                $this->assertQuery(
                    "from index 'test' where boost(search(tags, \$p0), 3) or boost(search(tags, \$p1), 20) or boost(search(tags, \$p2), 13)",
                    ["p0" => "i love cats", "p1" => "i love bugs", "p2" => "canine love"],
                    $query
                );

                $images = $query->toList();

                $this->assertCount(3, $images);
                $this->assertEquals("images/3-A", $images[0]->getId());
                $this->assertEquals("images/2-A", $images[1]->getId());
                $this->assertEquals("images/1-A", $images[2]->getId());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testMultipleSearches(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeImages($store, self::image(null, ["cats", "animal", "feline"], ["oren", "ayende"]));

            $this->putTestIndex($store, "from doc in docs.Images select new { doc.tags, doc.users }");

            $session = $store->openSession();
            try {
                $query = $session->query(Image::class, Query::index("test"))
                    ->waitForNonStaleResults()
                    ->search("tags", "i love cats")
                    ->search("users", "oren");

                $this->assertQuery(
                    "from index 'test' where search(tags, \$p0) or search(users, \$p1)",
                    ["p0" => "i love cats", "p1" => "oren"],
                    $query
                );
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCan_have_special_characters_in_search_text(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (str_split("+-!(){}:[]^\"~*") as $specialCharacter) {
                    $query = $session->query(Image::class)
                        ->waitForNonStaleResults()
                        ->search("name", $specialCharacter);

                    $this->assertQuery("from 'Images' where search(name, \$p0)", ["p0" => $specialCharacter], $query);

                    $this->assertEmpty($query->toList());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCan_have_special_characters_in_search_text_string(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $query = $session->query(Image::class)
                    ->waitForNonStaleResults()
                    ->search("name", "He said: hello there");

                $this->assertQuery("from 'Images' where search(name, \$p0)", ["p0" => "He said: hello there"], $query);

                $this->assertEmpty($query->toList());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCan_search_on_array_of_strings(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeImages(
                $store,
                self::image("Great Photo buddy", id: "1"),
                self::image("Nice Photo of the sky", id: "2"),
                self::image("Amazing Photo of flying raven", id: "3"),
                self::image("Stunning photo of hibernating rhino", id: "4")
            );

            $session = $store->openSession();
            try {
                $query = $session->query(Image::class)
                    ->waitForNonStaleResults()
                    ->search("name", ["buddy", "sky", "raven", "rhino"]);

                $this->assertCount(4, $query->toList());

                $this->assertQuery("from 'Images' where search(name, \$p0)", ["p0" => "buddy sky raven rhino"], $query);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
