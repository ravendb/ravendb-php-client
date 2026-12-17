<?php

namespace tests\RavenDB\Test\Querying\Linq\_UsingRavenQueryProviderTest;

use DateInterval;
use DateTime;
use DateTimeZone;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Exceptions\IllegalStateException;
use tests\RavenDB\RemoteTestBase;

class UsingRavenQueryProviderTest extends RemoteTestBase
{
    public function testCanPerformSkipTakeQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new UserIndex())->execute($store);
            $this->addUsers($store);
            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $names = fn(int $skip, ?int $take) => array_map(
                    fn(User $u) => $u->getName(),
                    $this->queryUsersOlderThanZero($session, $skip, $take)
                );

                $this->assertCount(4, $names(0, null));
                $this->assertCount(3, $names(0, 3));

                $skipResults = $names(1, null);
                $this->assertCount(3, $skipResults);
                $this->assertNotContains('Alan', $skipResults);

                $skipTakeResults = $names(1, 2);
                $this->assertCount(2, $skipTakeResults);
                $this->assertNotContains('Alan', $skipTakeResults);
                $this->assertNotContains('Zoe', $skipTakeResults);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanPerformFirstAndFirstOrDefaultQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new UserIndex())->execute($store);
            $this->addUsers($store);
            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $firstItem = $session->query(User::class, UserIndex::class)
                    ->orderBy('name')
                    ->first();
                $this->assertEquals('Alan', $firstItem->getName());

                $firstAgeItem = $session->query(User::class, UserIndex::class)
                    ->whereEquals('age', 60)
                    ->first();
                $this->assertEquals('Bob', $firstAgeItem->getName());

                $firstDefaultItem = $session->query(User::class, UserIndex::class)
                    ->whereEquals('age', 15)
                    ->firstOrDefault();
                $this->assertNull($firstDefaultItem);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanPerformSingleAndSingleOrDefaultQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new UserSearchIndex())->execute($store);
            $this->addUsers($store);
            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $singleItem = $session->query(User::class, UserSearchIndex::class)
                    ->whereEquals('name', 'James')
                    ->single();
                $this->assertEquals(25, $singleItem->getAge());
                $this->assertEquals('James', $singleItem->getName());

                $this->assertThrowsIllegalState(fn() => $session->query(User::class, UserSearchIndex::class)->single());
                $this->assertThrowsIllegalState(fn() => $session->query(User::class, UserSearchIndex::class)->whereEquals('age', 30)->single());
                $this->assertThrowsIllegalState(fn() => $session->query(User::class, UserSearchIndex::class)->whereEquals('age', 30)->singleOrDefault());

                $singleOrDefaultItem = $session->query(User::class, UserSearchIndex::class)
                    ->whereEquals('age', 75)
                    ->singleOrDefault();
                $this->assertNull($singleOrDefaultItem);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanPerformBooleanQueries(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach ([['Male Age 25', false], ['Male Age 28', true], ['Male Age 35', false]] as [$info, $active]) {
                    $user = new User();
                    $user->setName('Matt');
                    $user->setInfo($info);
                    $user->setActive($active);
                    $session->store($user);
                }
                $session->saveChanges();

                (new UserSearchIndex())->execute($store);
                $this->waitForIndexing($store);

                $activeUsers = $session->query(User::class, UserSearchIndex::class)
                    ->whereEquals('name', 'Matt')
                    ->andAlso()
                    ->whereEquals('active', true)
                    ->toList();
                $this->assertCount(1, $activeUsers);
                $this->assertTrue($activeUsers[0]->getActive());

                $inactiveUsers = $session->query(User::class, UserSearchIndex::class)
                    ->whereEquals('name', 'Matt')
                    ->andAlso()
                    ->not()
                    ->whereEquals('active', true)
                    ->toList();
                $this->assertCount(2, $inactiveUsers);
                foreach ($inactiveUsers as $user) {
                    $this->assertFalse($user->getActive());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanPerformDateTimeComparisonQueries(): void
    {
        $firstTime = new DateTime('now', new DateTimeZone('UTC'));
        $secondTime = (clone $firstTime)->add(new DateInterval('P1M'));
        $thirdTime = (clone $secondTime)->add(new DateInterval('P1M'));

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (['First' => $firstTime, 'Second' => $secondTime, 'Third' => $thirdTime] as $name => $created) {
                    $user = new User();
                    $user->setName($name);
                    $user->setCreated($created);
                    $session->store($user);
                }
                $session->saveChanges();

                (new UserIndex())->execute($store);
                $this->waitForIndexing($store);

                $names = fn($query) => array_map(fn(User $u) => $u->getName(), $query->toList());
                $query = fn() => $session->query(User::class, UserIndex::class);

                $this->assertCount(3, $query()->toList());
                $this->assertEquals(['Third'], $names($query()->whereGreaterThan('created', $secondTime)));
                $this->assertEqualsCanonicalizing(['Second', 'Third'], $names($query()->whereGreaterThanOrEqual('created', $secondTime)));
                $this->assertEquals(['First'], $names($query()->whereLessThan('created', $secondTime)));
                $this->assertEqualsCanonicalizing(['First', 'Second'], $names($query()->whereLessThanOrEqual('created', $secondTime)));
                $this->assertEquals(['Second'], $names($query()->whereEquals('created', $secondTime)));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testDoesNotIgnoreExpressionsBeforeWhere(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (['Third' => 18, 'First' => 10, 'Second' => 20] as $name => $age) {
                    $user = new User();
                    $user->setName($name);
                    $user->setAge($age);
                    $session->store($user);
                }
                $session->saveChanges();

                (new UserIndex())->execute($store);
                $this->waitForIndexing($store);

                $result = $session->query(User::class, UserIndex::class)
                    ->orderBy('name')
                    ->whereGreaterThanOrEqual('age', 18)
                    ->toList();

                $this->assertCount(2, $result);
                $this->assertEquals('Second', $result[0]->getName());
                $this->assertEquals('Third', $result[1]->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanUseInequalityToCompareDates(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new DateTimeIndex())->execute($store);

            $currentTime = new DateTime('now', new DateTimeZone('UTC'));
            $session = $store->openSession();
            try {
                foreach (['PT1H', 'PT2H', 'PT1M', 'PT10S'] as $offset) {
                    $info = new DateTimeInfo();
                    $info->setTimeOfDay((clone $currentTime)->add(new DateInterval($offset)));
                    $session->store($info);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->query(DateTimeInfo::class, DateTimeIndex::class)
                    ->waitForNonStaleResults()
                    ->whereGreaterThan('timeOfDay', $currentTime)
                    ->toList();

                $results = $session->query(DateTimeInfo::class, DateTimeIndex::class)
                    ->whereNotEquals('timeOfDay', new DateTime('0001-01-01T00:00:00', new DateTimeZone('UTC')))
                    ->toList();
                $this->assertNotEmpty($results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanDoProjectionInQueryResult(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new ByLineCost())->execute($store);

            $session = $store->openSession();
            try {
                $session->store($this->order([[1.59, 5], [7.59, 3]]));
                $session->store($this->order([[0.59, 9]]));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $explicitFields = $session->documentQuery(OrderItem::class, ByLineCost::class)
                    ->whereGreaterThan('cost', 1.0)
                    ->selectFields(SomeDataProjection::class, 'cost')
                    ->toList();

                $projectionResult = $session->query(OrderItem::class, ByLineCost::class)
                    ->whereGreaterThan('cost', 1.0)
                    ->selectFields(SomeDataProjection::class)
                    ->toList();

                $this->assertCount(2, $explicitFields);
                $this->assertSameSize($explicitFields, $projectionResult);
                foreach ($explicitFields as $i => $item) {
                    $this->assertEquals($item->getCost(), $projectionResult[$i]->getCost());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanUseInArrayInWhereClause(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeOrderItems($store, [[1.59, 5], [7.59, 3], [1.59, 4], [1.39, 3]]);

            $session = $store->openSession();
            try {
                $items = $session->query(OrderItem::class)
                    ->waitForNonStaleResults()
                    ->whereIn('quantity', [3.0, 5.0])
                    ->toList();

                $this->assertCount(3, $items);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanUseStringsInArrayInWhereClause(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeOrderItems($store, [
                [1.59, 5, null, 'First'],
                [7.59, 3, null, 'Second'],
                [1.59, 4, null, 'Third'],
                [1.39, 3, null, 'Fourth'],
            ]);

            foreach ([['', 'First'], ['First', '']] as $descriptions) {
                $session = $store->openSession();
                try {
                    $items = $session->query(OrderItem::class)
                        ->waitForNonStaleResults()
                        ->whereIn('description', $descriptions)
                        ->toList();

                    $this->assertCount(1, $items);
                } finally {
                    $session->close();
                }
            }
        } finally {
            $store->close();
        }
    }

    public function testCanUseEnumsInArrayInWhereClause(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeOrderItemsWithCountries($store);

            $session = $store->openSession();
            try {
                $items = $session->query(OrderItem::class)
                    ->waitForNonStaleResults()
                    ->whereIn('country', [Origin::unitedStates()])
                    ->toList();

                $this->assertCount(1, $items);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanUseEnumsInIEnumerableInWhereClause(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeOrderItemsWithCountries($store);

            $session = $store->openSession();
            try {
                $items = $session->query(OrderItem::class)
                    ->waitForNonStaleResults()
                    ->whereIn('country', [Origin::africa()])
                    ->toList();

                $this->assertCount(3, $items);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanUseInIEnumerableInWhereClauseWithNegation(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeOrderItems($store, [[1.59, 5], [7.59, 3], [1.59, 4], [1.39, 3]]);

            $session = $store->openSession();
            try {
                $items = $session->query(OrderItem::class)
                    ->waitForNonStaleResults()
                    ->not()
                    ->whereIn('quantity', [3.0, 5.0])
                    ->toList();

                $this->assertCount(1, $items);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanUseInIEnumerableNotInWhereClauseOnId(): void
    {
        $store = $this->getDocumentStore();
        try {
            $guid1 = $this->guid();
            $customerId = $this->guid();
            $this->storeOrderItems($store, [
                [1.59, 5, null, null, $this->guid(), $customerId],
                [7.59, 3, null, null, $guid1, $customerId],
                [1.59, 4, null, null, $this->guid(), $customerId],
                [1.39, 3, null, null, $this->guid(), $customerId],
            ]);

            $session = $store->openSession();
            try {
                $items = $session->query(OrderItem::class)
                    ->waitForNonStaleResults()
                    ->whereGreaterThan('quantity', 4)
                    ->andAlso()
                    ->whereEquals('customerId', $customerId)
                    ->andAlso()
                    ->not()
                    ->whereIn('id', [$guid1])
                    ->toList();

                $this->assertCount(1, $items);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function addUsers(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            foreach (['Alan' => 30, 'James' => 25, 'Bob' => 60, 'Zoe' => 30] as $name => $age) {
                $user = new User();
                $user->setName($name);
                $user->setAge($age);
                $session->store($user);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private function queryUsersOlderThanZero($session, int $skip, ?int $take): array
    {
        $query = $session->query(User::class, UserIndex::class)
            ->orderBy('name')
            ->whereGreaterThan('age', 0)
            ->skip($skip);
        if ($take !== null) {
            $query->take($take);
        }
        return $query->toList();
    }

    private function assertThrowsIllegalState(callable $action): void
    {
        try {
            $action();
            $this->fail('Expected IllegalStateException');
        } catch (IllegalStateException) {
        }
    }

    private function order(array $lines): Order
    {
        $items = new OrderItemList();
        foreach ($lines as [$cost, $quantity]) {
            $item = new OrderItem();
            $item->setCost($cost);
            $item->setQuantity($quantity);
            $items->append($item);
        }
        $order = new Order();
        $order->setLines($items);
        return $order;
    }

    private function storeOrderItemsWithCountries(DocumentStoreInterface $store): void
    {
        $this->storeOrderItems($store, [
            [1.59, 5, Origin::africa()],
            [7.59, 3, Origin::africa()],
            [1.59, 4, Origin::unitedStates()],
            [1.39, 3, Origin::africa()],
        ]);
    }

    private function storeOrderItems(DocumentStoreInterface $store, array $rows): void
    {
        $session = $store->openSession();
        try {
            foreach ($rows as $row) {
                [$cost, $quantity, $country, $description, $id, $customerId] = $row + [null, null, null, null, null, null];
                $item = new OrderItem();
                $item->setId($id);
                $item->setCustomerId($customerId);
                $item->setCost($cost);
                $item->setQuantity($quantity);
                $item->setCountry($country);
                $item->setDescription($description);
                $session->store($item);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private function guid(): string
    {
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex(random_bytes(16)), 4));
    }
}
