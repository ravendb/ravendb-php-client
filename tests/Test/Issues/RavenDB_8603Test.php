<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\PatchByQueryOperation;
use RavenDB\Type\Duration;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_8603Test extends RemoteTestBase
{
    public function testShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            $input = new User();
            $input->setName("THIS IS EVIL STRING" . str_repeat("\n", 59) . "THIS IS EVIL STRING");

            $input2 = new User();
            $input2->setName("THIS IS ANOTHER EVIL STRING" . str_repeat("\r\n", 59) . "THIS IS ANOTHER EVIL STRING");

            $session = $store->openSession();
            try {
                $session->store($input, "users/1");
                $session->store($input2, "users/2");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertNamesLoaded($store, $input->getName(), $input2->getName());

            $operation = $store->operations()->sendAsync(new PatchByQueryOperation("from Users update { this.test = 'test'; }"));
            $operation->waitForCompletion(Duration::ofMinutes(5));

            $this->assertNamesLoaded($store, $input->getName(), $input2->getName());
        } finally {
            $store->close();
        }
    }

    private function assertNamesLoaded(DocumentStoreInterface $store, string $name1, string $name2): void
    {
        $session = $store->openSession();
        try {
            $this->assertEquals($name1, $session->load(User::class, "users/1")->getName());
            $this->assertEquals($name2, $session->load(User::class, "users/2")->getName());
        } finally {
            $session->close();
        }
    }
}
