<?php

namespace tests\RavenDB\Test\Issues\RavenDB_19482Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_19482Test extends RemoteTestBase
{
    public function testCan_Project_Into(): void
    {
        $store = $this->getDocumentStore();
        try {
            $name = "Grisha";
            $order = "orders/1";

            $session = $store->openSession();
            try {
                $user = new MyUser();
                $user->setName($name);
                $user->setOrder($order);
                $session->store($user);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $query = $session->query(MyUser::class)->selectFields(MyUser::class);

                $result = $query->toList();

                $this->assertEquals($name, $result[0]->getName());
                $this->assertEquals($order, $result[0]->getOrder());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
