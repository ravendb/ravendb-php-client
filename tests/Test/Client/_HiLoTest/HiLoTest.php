<?php

namespace tests\RavenDB\Test\Client\_HiLoTest;

use RavenDB\Documents\DocumentStore;
use RavenDB\Documents\Identity\HiLoIdGenerator;
use RavenDB\Documents\Identity\MultiDatabaseHiLoIdGenerator;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class HiLoTest extends RemoteTestBase
{
    public function testHiloCanNotGoDown(): void
    {
        $store = $this->getDocumentStore();
        try {

            $session = $store->openSession();
            try {
                $hiloDoc = new HiloDoc();
                $hiloDoc->setMax(32);

                $session->store($hiloDoc, "Raven/Hilo/users");
                $session->saveChanges();

                $hiLoKeyGenerator = new HiLoIdGenerator("users", $store, $store->getDatabase(), $store->getConventions()->getIdentityPartsSeparator());

                $ids = [];
                $ids[] = $hiLoKeyGenerator->nextId();

                $hiloDoc->setMax(12);
                $session->store($hiloDoc, "Raven/Hilo/users", null);
                $session->saveChanges();

                for ($i = 0; $i < 128; $i++) {
                    $nextId = $hiLoKeyGenerator->nextId();
                    $this->assertNotContains($nextId, $ids);
                    $ids[] = $nextId;
                }

                $this->assertEquals(count($ids), count(array_unique($ids)));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testHiLoMultiDb(): void
    {
        $store = $this->getDocumentStore();
        try {

            $session = $store->openSession();
            try {
                $hiloDoc = new HiloDoc();
                $hiloDoc->setMax(64);
                $session->store($hiloDoc, "Raven/Hilo/users");

                $productsHilo = new HiloDoc();
                $productsHilo->setMax(128);
                $session->store($productsHilo, "Raven/Hilo/products");

                $session->saveChanges();

                $multiDbHilo = new MultiDatabaseHiLoIdGenerator($store);
                $generateDocumentKey = $multiDbHilo->generateDocumentId(null, new User());
                $this->assertEquals("users/65-A", $generateDocumentKey);

                $generateDocumentKey = $multiDbHilo->generateDocumentId(null, new Product());
                $this->assertEquals("products/129-A", $generateDocumentKey);

            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

//    public void generate_HiLo_Ids() throws Exception {
//        try (DocumentStore store = getDocumentStore()) {
//            MultiDatabaseHiLoIdGenerator multiDbHiLo = new MultiDatabaseHiLoIdGenerator(store);
//
//            ConcurrentHashMap<Long, Boolean> usersIds = new ConcurrentHashMap<>();
//            ConcurrentHashMap<Long, Boolean> productsIds = new ConcurrentHashMap<>();
//
//            int count = 10;
//
//            CompletableFuture[] futures = IntStream.range(0, count).mapToObj(x -> CompletableFuture.runAsync(() -> {
//                Long id = multiDbHiLo.generateNextIdFor(null, "Users");
//                assertThat(usersIds)
//                        .doesNotContainKey(id);
//                usersIds.put(id, true);
//
//                id = multiDbHiLo.generateNextIdFor(null, "Products");
//                assertThat(productsIds)
//                        .doesNotContainKey(id);
//                productsIds.put(id, true);
//            })).toArray(CompletableFuture[]::new);
//
//            CompletableFuture.allOf(futures).get();
//
//            assertThat(usersIds)
//                    .hasSize(count);
//            assertThat(productsIds)
//                    .hasSize(count);
//
//            futures = IntStream.range(0, count).mapToObj(x -> CompletableFuture.runAsync(() -> {
//                long id = store.getHiLoIdGenerator().generateNextIdFor(null, "Users");
//                assertThat(usersIds)
//                        .doesNotContainKey(id);
//                usersIds.put(id, true);
//
//                id = store.getHiLoIdGenerator().generateNextIdFor(null, "Products");
//                assertThat(productsIds)
//                        .doesNotContainKey(id);
//                productsIds.put(id, true);
//
//                id = store.getHiLoIdGenerator().generateNextIdFor(null, User.class);
//                assertThat(usersIds)
//                        .doesNotContainKey(id);
//                usersIds.put(id, true);
//
//                id = store.getHiLoIdGenerator().generateNextIdFor(null, new Product());
//                assertThat(productsIds)
//                        .doesNotContainKey(id);
//                productsIds.put(id, true);
//
//                id = store.getHiLoIdGenerator().generateNextIdFor(null, new User());
//                assertThat(usersIds)
//                        .doesNotContainKey(id);
//                usersIds.put(id, true);
//
//                id = store.getHiLoIdGenerator().generateNextIdFor(null, Product.class);
//                assertThat(productsIds)
//                        .doesNotContainKey(id);
//                productsIds.put(id, true);
//            })).toArray(CompletableFuture[]::new);
//
//            CompletableFuture.allOf(futures).get();
//
//            assertThat(usersIds)
//                    .hasSize(count * 4);
//            assertThat(productsIds)
//                    .hasSize(count * 4);
//
//        }
//    }

    public function testCapacityShouldDouble(): void
    {
        $store = $this->getDocumentStore();
        try {

            $hiLoIdGenerator = new HiLoIdGenerator("users", $store, $store->getDatabase(), $store->getConventions()->getIdentityPartsSeparator());

            $session = $store->openSession();
            try {
                $hiloDoc = new HiloDoc();
                $hiloDoc->setMax(64);
                $session->store($hiloDoc, "Raven/Hilo/users");
                $session->saveChanges();

                for ($i = 0; $i < 32; $i++) {
                    $hiLoIdGenerator->generateDocumentId(new User());
                }
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $hiloDoc = $session->load(HiloDoc::class, "Raven/Hilo/users");
                $max = $hiloDoc->getMax();
                $this->assertEquals(96, $max);

                //we should be receiving a range of 64 now
                $hiLoIdGenerator->generateDocumentId(new User());
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $hiloDoc = $session->load(HiloDoc::class, "Raven/Hilo/users");
                $max = $hiloDoc->getMax();

                // test fails here, we receive 128, not 160 from server as max - server doesn't respond with expected range
                $this->assertEquals(160, $max);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testReturnUnusedRangeOnClose(): void
    {
        $store = $this->getDocumentStore();
        try {

            $newStore = new DocumentStore();
            $newStore->setUrls($store->getUrls());
            $newStore->setDatabase($store->getDatabase());

            $newStore->initialize();

            $session = $newStore->openSession();
            try {
                $hiloDoc = new HiloDoc();
                $hiloDoc->setMax(32);
                $session->store($hiloDoc, "Raven/Hilo/users");

                $session->saveChanges();

                $session->store(new User());
                $session->store(new User());

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $newStore->close(); //on document store close, hilo-return should be called

            $newStore = new DocumentStore();
            $newStore->setUrls($store->getUrls());
            $newStore->setDatabase($store->getDatabase());

            $newStore->initialize();

            $session = $newStore->openSession();
            try {
                $hiloDoc = $session->load(HiloDoc::class, "Raven/Hilo/users");
                $max = $hiloDoc->getMax();
                $this->assertEquals(34, $max);
            } finally {
                $session->close();
            }

            $newStore->close(); //on document store close, hilo-return should be called
        } finally {
            $store->close();
        }
    }

    // we already decide to not implement async call at the moment, so this test is not going be implemented at the moment
    public function atestDoesNotGetAnotherRangeWhenDoingParallelRequests(): void
    {
        $store = $this->getDocumentStore();
        try {
//            $parallelLevel = 32;

//            List<User> users = IntStream.range(0, parallelLevel).mapToObj(x -> new User()).collect(Collectors.toList());

//            CompletableFuture<Void>[] futures = IntStream.range(0, parallelLevel).mapToObj(x -> CompletableFuture.runAsync(() -> {
//                User user = users.get(x);
//                IDocumentSession session = $store->openSession();
//                $session->store(user);
//                $session->saveChanges();
//            })).toArray(CompletableFuture[]::new);
//
//            CompletableFuture.allOf(futures).get();
//
//            users.stream()
//                    .map(User::getId)
//                    .map(id -> id.split("/")[1])
//                    .map(x -> x.split("-")[0])
//                    .forEach(numericPart -> {
//                        assertThat(Integer.valueOf(numericPart))
//                                .isLessThan(33);
//                    });

        } finally {
            $store->close();
        }
    }

    public function testGenerateNextIdAndGenerateDocumentIdUseTheSameHiLoRange(): void
    {
        $store = $this->getDocumentStore();
        try {
            $hiLo = $store->getHiLoIdGenerator();

            $this->assertEquals(1, $hiLo->generateNextIdFor(null, new User()));
            $this->assertEquals(2, $hiLo->generateNextIdFor(null, User::class));
            $this->assertEquals(3, $hiLo->generateNextIdFor(null, "Users"));

            $this->assertEquals("users/4-A", $hiLo->generateDocumentId(null, new User()));
            $this->assertEquals("users/5-A", $hiLo->generateDocumentId(null, User::class));
            $this->assertEquals("users/6-A", $hiLo->generateDocumentId(null, "Users"));

            $session = $store->openSession();
            try {
                $user = new User();
                $session->store($user);
                $this->assertEquals("users/7-A", $session->advanced()->getDocumentId($user));
            } finally {
                $session->close();
            }

            $hiLo->generateNextIdFor(null, new User());
            $hiLo->generateNextIdFor(null, User::class);
            $this->assertEquals(10, $hiLo->generateNextIdFor(null, "Users"));
        } finally {
            $store->close();
        }
    }

    public function testSequentialGenerationNoClashesOrGaps(): void
    {
        $store = $this->getDocumentStore();
        try {
            $generator = new HiLoIdGenerator("When_generating_lots_of_keys_concurrently_there_are_no_clashes", $store, $store->getDatabase(), $store->getConventions()->getIdentityPartsSeparator());

            $ids = [];
            for ($i = 0; $i < 2000; $i++) {
                $ids[] = $generator->nextId();
            }

            $this->assertEquals(range(1, 2000), $ids);
        } finally {
            $store->close();
        }
    }

    public function testHiLoKeyGeneratorWorksWithoutAggressiveCaching(): void
    {
        $store = $this->getDocumentStore();
        try {
            $generator = new HiLoIdGenerator("users", $store, $store->getDatabase(), $store->getConventions()->getIdentityPartsSeparator());

            $this->assertEquals(1, $generator->nextId());
            $this->assertEquals(2, $generator->nextId());
        } finally {
            $store->close();
        }
    }
}
