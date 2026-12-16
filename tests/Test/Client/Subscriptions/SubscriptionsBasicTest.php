<?php

namespace tests\RavenDB\Test\Client\Subscriptions;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\TimeSeries\TimeSeriesRangeType;
use RavenDB\Documents\Session\Loaders\SubscriptionIncludeBuilderInterface;
use RavenDB\Documents\Subscriptions\DocumentSubscriptions;
use RavenDB\Documents\Subscriptions\SubscriptionCreationOptions;
use RavenDB\Documents\Subscriptions\SubscriptionState;
use RavenDB\Documents\Subscriptions\SubscriptionUpdateOptions;
use RavenDB\Exceptions\Documents\Subscriptions\SubscriptionDoesNotExistException;
use RavenDB\Exceptions\Documents\Subscriptions\SubscriptionNameException;
use RavenDB\Primitives\TimeValue;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class SubscriptionsBasicTest extends RemoteTestBase
{
    public function testCanDisableSubscriptionViaApi(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            $subscription = $store->subscriptions()->create(User::class);

            $store->subscriptions()->disable($subscription);

            $subscriptions = $store->subscriptions()->getSubscriptions(0, 10);
            $this->assertTrue($subscriptions[0]->isDisabled());

            $store->subscriptions()->enable($subscription);

            $subscriptions = $store->subscriptions()->getSubscriptions(0, 10);
            $this->assertFalse($subscriptions[0]->isDisabled());
        } finally {
            $store->close();
        }
    }

    public function testCanDeleteSubscription(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            $id1 = $store->subscriptions()->create(User::class);
            $id2 = $store->subscriptions()->create(User::class);

            $subscriptions = $store->subscriptions()->getSubscriptions(0, 5);
            $this->assertCount(2, $subscriptions);

            $subscriptionState = $store->subscriptions()->getSubscriptionState($id1);
            $this->assertNull($subscriptionState->getChangeVectorForNextBatchStartingPoint());
            $this->assertEquals($id1, $subscriptionState->getSubscriptionName());
            $this->assertEquals("from 'Users' as doc", $subscriptionState->getQuery());

            $store->subscriptions()->delete($id1);
            $store->subscriptions()->delete($id2);

            $subscriptions = $store->subscriptions()->getSubscriptions(0, 5);
            $this->assertCount(0, $subscriptions);
        } finally {
            $store->close();
        }
    }

    public function testCanUpdateSubscriptionByName(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            $subsId = $store->subscriptions()->create(self::creationOptions("from Users", "Created"));

            $state = $this->singleSubscription($store);
            $this->assertEquals("Created", $state->getSubscriptionName());
            $this->assertEquals("from Users", $state->getQuery());

            $newQuery = "from Users where age > 18";

            $updateOptions = new SubscriptionUpdateOptions();
            $updateOptions->setName($subsId);
            $updateOptions->setQuery($newQuery);
            $store->subscriptions()->update($updateOptions);

            $newState = $this->singleSubscription($store);
            $this->assertEquals($state->getSubscriptionName(), $newState->getSubscriptionName());
            $this->assertEquals($newQuery, $newState->getQuery());
            $this->assertEquals($state->getSubscriptionId(), $newState->getSubscriptionId());
        } finally {
            $store->close();
        }
    }

    public function testCanUpdateSubscriptionById(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            $store->subscriptions()->create(self::creationOptions("from Users", "Created"));

            $state = $this->singleSubscription($store);

            $newQuery = "from Users where age > 18";

            $updateOptions = new SubscriptionUpdateOptions();
            $updateOptions->setId($state->getSubscriptionId());
            $updateOptions->setQuery($newQuery);
            $store->subscriptions()->update($updateOptions);

            $newState = $this->singleSubscription($store);
            $this->assertEquals($state->getSubscriptionName(), $newState->getSubscriptionName());
            $this->assertEquals($newQuery, $newState->getQuery());
            $this->assertEquals($state->getSubscriptionId(), $newState->getSubscriptionId());
        } finally {
            $store->close();
        }
    }

    public function testUpdateNonExistentSubscriptionShouldThrow(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            $name = "Update";
            $id = 322;

            $updateOptions = new SubscriptionUpdateOptions();
            $updateOptions->setName($name);
            $this->assertUpdateThrowsDoesNotExist($store, $updateOptions);

            $updateOptions = new SubscriptionUpdateOptions();
            $updateOptions->setName($name);
            $updateOptions->setId($id);
            $this->assertUpdateThrowsDoesNotExist($store, $updateOptions);

            $subsId = $store->subscriptions()->create(self::creationOptions("from Users", "Created"));

            $updateOptions = new SubscriptionUpdateOptions();
            $updateOptions->setName($subsId);
            $updateOptions->setId($id);
            $this->assertUpdateThrowsDoesNotExist($store, $updateOptions);
        } finally {
            $store->close();
        }
    }

    public function testUpdateSubscriptionShouldReturnNotModified(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            $updateOptions = new SubscriptionUpdateOptions();
            $updateOptions->setQuery("from Users");
            $updateOptions->setName("Created");

            $store->subscriptions()->create($updateOptions);
            $state = $this->singleSubscription($store);

            $this->assertEquals("Created", $store->subscriptions()->update($updateOptions));

            $newState = $this->singleSubscription($store);
            $this->assertEquals($state->getSubscriptionName(), $newState->getSubscriptionName());
            $this->assertEquals($state->getQuery(), $newState->getQuery());
            $this->assertEquals($state->getSubscriptionId(), $newState->getSubscriptionId());
        } finally {
            $store->close();
        }
    }

    public function testSubscriptionLongName(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            $options = new SubscriptionCreationOptions();
            $options->setName(str_repeat("a", 2266));

            $this->expectException(SubscriptionNameException::class);
            $store->subscriptions()->create(User::class, $options);
        } finally {
            $store->close();
        }
    }

    public function testCanUpdateSubscriptionPinToMentorNodeByName(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            $options = self::creationOptions("from Users", "Created");
            $options->setMentorNode("A");
            $subsId = $store->subscriptions()->create($options);

            $state = $this->singleSubscription($store);
            $this->assertEquals("A", $state->getMentorNode());
            $this->assertFalse($state->isPinToMentorNode());

            $updateOptions = new SubscriptionUpdateOptions();
            $updateOptions->setName($subsId);
            $updateOptions->setPinToMentorNode(true);
            $store->subscriptions()->update($updateOptions);

            $newState = $this->singleSubscription($store);
            $this->assertEquals($state->getSubscriptionId(), $newState->getSubscriptionId());
            $this->assertEquals("from Users", $newState->getQuery());
            $this->assertTrue($newState->isPinToMentorNode());
        } finally {
            $store->close();
        }
    }

    public function testCanUpdateDisabledByName(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            $subsId = $store->subscriptions()->create(self::creationOptions("from Users", "Created"));

            $state = $this->singleSubscription($store);
            $this->assertFalse($state->isDisabled());

            $updateOptions = new SubscriptionUpdateOptions();
            $updateOptions->setName($subsId);
            $updateOptions->setDisabled(true);
            $store->subscriptions()->update($updateOptions);

            $newState = $this->singleSubscription($store);
            $this->assertEquals($state->getSubscriptionId(), $newState->getSubscriptionId());
            $this->assertTrue($newState->isDisabled());
        } finally {
            $store->close();
        }
    }

    public function testCanCreateByUpdateSubscription(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            $query = "from Users";
            $name = "Created";
            $id = 1000;

            $this->assertCount(0, $store->subscriptions()->getSubscriptions(0, 5));

            $updateOptions = new SubscriptionUpdateOptions();
            $updateOptions->setQuery($query);
            $updateOptions->setName($name);
            $updateOptions->setCreateNew(true);
            $store->subscriptions()->update($updateOptions);

            $newState = $this->singleSubscription($store);
            $this->assertEquals($name, $newState->getSubscriptionName());
            $this->assertEquals($query, $newState->getQuery());

            $updateOptions = new SubscriptionUpdateOptions();
            $updateOptions->setQuery($query);
            $updateOptions->setId($id);
            $updateOptions->setCreateNew(true);
            $store->subscriptions()->update($updateOptions);

            $newState = $this->findByName($store, 2, strval($id));
            $this->assertEquals($query, $newState->getQuery());
            $this->assertEquals($id, $newState->getSubscriptionId());

            $id++;
            $name .= "New";
            $updateOptions = new SubscriptionUpdateOptions();
            $updateOptions->setQuery($query);
            $updateOptions->setName($name);
            $updateOptions->setId($id);
            $updateOptions->setCreateNew(true);
            $store->subscriptions()->update($updateOptions);

            $newState = $this->findByName($store, 3, $name);
            $this->assertEquals($query, $newState->getQuery());
            $this->assertEquals($id, $newState->getSubscriptionId());

            $oldId = $id;
            $id++;
            $query .= " where age > 322";

            $updateOptions = new SubscriptionUpdateOptions();
            $updateOptions->setQuery($query);
            $updateOptions->setName($name);
            $updateOptions->setId($id);
            $updateOptions->setCreateNew(true);
            $store->subscriptions()->update($updateOptions);

            $newState = $this->findByName($store, 3, $name);
            $this->assertEquals($query, $newState->getQuery());
            $this->assertEquals($oldId, $newState->getSubscriptionId());
        } finally {
            $store->close();
        }
    }

    public function testCanCreateDisabledSubscriptionByUpdateSubscriptionAndThenUpdate(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            $updateOptions = new SubscriptionUpdateOptions();
            $updateOptions->setQuery("from Users");
            $updateOptions->setName("Created");
            $updateOptions->setDisabled(true);
            $updateOptions->setCreateNew(true);
            $store->subscriptions()->update($updateOptions);

            $newState = $this->singleSubscription($store);
            $this->assertEquals("Created", $newState->getSubscriptionName());
            $this->assertEquals("from Users", $newState->getQuery());
            $this->assertTrue($newState->isDisabled());

            $updateOptions = new SubscriptionUpdateOptions();
            $updateOptions->setName("Created");
            $updateOptions->setDisabled(false);
            $store->subscriptions()->update($updateOptions);

            $this->assertFalse($this->singleSubscription($store)->isDisabled());
        } finally {
            $store->close();
        }
    }

    public function testCanCreateSubscriptionWithIncludes(): void
    {
        $store = $this->getDocumentStore("subscriptions");
        try {
            $options = new SubscriptionCreationOptions();
            $options->setIncludes(function (SubscriptionIncludeBuilderInterface $builder) {
                $builder
                    ->includeDocuments("addressId")
                    ->includeCounter("likes")
                    ->includeTimeSeries("heartRate", TimeSeriesRangeType::last(), TimeValue::ofDays(1))
                    ->includeTimeSeries(["steps", "pulse"], TimeSeriesRangeType::last(), 11);
            });

            $name = $store->subscriptions()->create(User::class, $options);

            $state = $store->subscriptions()->getSubscriptionState($name);
            $this->assertEquals(
                "from 'Users' as doc" . PHP_EOL
                . "include doc.addressId,counters('likes'),timeseries('heartRate', last(86400, 'Second')),timeseries('steps', last(11)),timeseries('pulse', last(11))",
                $state->getQuery()
            );
        } finally {
            $store->close();
        }
    }

    public function testCreateForRevisionsBuildsRevisionsQuery(): void
    {
        $options = DocumentSubscriptions::createSubscriptionOptionsFromClass(new DocumentConventions(), null, User::class, true);

        $this->assertEquals("from 'Users' (Revisions = true) as doc", $options->getQuery());
    }

    private static function creationOptions(string $query, string $name): SubscriptionCreationOptions
    {
        $options = new SubscriptionCreationOptions();
        $options->setQuery($query);
        $options->setName($name);
        return $options;
    }

    private function singleSubscription($store): SubscriptionState
    {
        $subscriptions = $store->subscriptions()->getSubscriptions(0, 5);
        $this->assertCount(1, $subscriptions);
        return $subscriptions[0];
    }

    private function findByName($store, int $expectedCount, string $name): SubscriptionState
    {
        $subscriptions = $store->subscriptions()->getSubscriptions(0, 5);
        $this->assertCount($expectedCount, $subscriptions);

        $matching = array_values(array_filter($subscriptions, fn(SubscriptionState $x) => $x->getSubscriptionName() == $name));
        $this->assertCount(1, $matching);
        return $matching[0];
    }

    private function assertUpdateThrowsDoesNotExist($store, SubscriptionUpdateOptions $options): void
    {
        try {
            $store->subscriptions()->update($options);
            $this->fail("Expected SubscriptionDoesNotExistException");
        } catch (SubscriptionDoesNotExistException $e) {
            $this->assertNotEmpty($e->getMessage());
        }
    }
}
