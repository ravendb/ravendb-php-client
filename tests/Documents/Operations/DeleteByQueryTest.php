<?php

namespace tests\RavenDB\Documents\Operations;

use RavenDB\Documents\Operations\GetOperationStateOperation;
use RavenDB\Documents\Operations\OperationState;
use RavenDB\Documents\Operations\OperationStatus;
use RavenDB\Primitives\OperationCancelledException;
use RavenDB\Documents\Queries\QueryOperationOptions;
use tests\RavenDB\RemoteTestBase;
use RavenDB\Documents\Queries\IndexQuery;
use tests\RavenDB\Infrastructure\Entity\User;
use RavenDB\Documents\Operations\DeleteByQueryOperation;

class DeleteByQueryTest extends RemoteTestBase
{
    public function testCanDeleteByQuery(): void
    {
        $store = $this->getDocumentStore();
        try {

            $session = $store->openSession();
            try {
                $user1 = new User();
                $user1->setAge(5);
                $session->store($user1);

                $user2 = new User();
                $user2->setAge(10);
                $session->store($user2);

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $options = new QueryOperationOptions();
            $options->setAllowStale(true);
            $options->setRetrieveDetails(true);

            $indexQuery = new IndexQuery();
            $indexQuery->setQuery("from users where age == 5");
            $operation = new DeleteByQueryOperation($indexQuery, $options);
            $asyncOp = $store->operations()->sendAsync($operation);

            $asyncOp->waitForCompletion();

            $session = $store->openSession();
            try {
                $this->assertEquals(1, $session->query(User::class)->count());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanKillOperationAndGetItsState(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                for ($i = 0; $i < 1000; $i++) {
                    $user = new User();
                    $user->setAge($i);
                    $session->store($user);
                }

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $options = new QueryOperationOptions();
            $options->setMaxOpsPerSecond(10);

            $operation = $store->operations()->sendAsync(new DeleteByQueryOperation("from users", $options));
            $operation->kill();

            try {
                $operation->waitForCompletion();
                $this->fail('Expected the killed operation to be canceled');
            } catch (OperationCancelledException) {
            }

            /** @var OperationState $state */
            $state = $store->maintenance()->send(new GetOperationStateOperation($operation->getId()));
            $this->assertInstanceOf(OperationState::class, $state);
            $this->assertEquals(OperationStatus::Canceled, $state->getStatus());

            $state = $store->maintenance()->forNode($operation->getNodeTag())->send(new GetOperationStateOperation($operation->getId()));
            $this->assertEquals(OperationStatus::Canceled, $state->getStatus());
        } finally {
            $store->close();
        }
    }
}
