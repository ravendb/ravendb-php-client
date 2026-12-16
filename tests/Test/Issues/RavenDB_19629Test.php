<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Session\SessionOptions;
use RavenDB\Documents\Session\TransactionMode;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_19629Test extends RemoteTestBase
{
    private static function clusterWideOptions(): SessionOptions
    {
        $sessionOptions = new SessionOptions();
        $sessionOptions->setTransactionMode(TransactionMode::clusterWide());
        return $sessionOptions;
    }

    public function testCanLoadAndSaveNonExistingDocument(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession(self::clusterWideOptions());
            try {
                $arava = $session->load(User::class, "users/arava") ?? new User();
                $session->store($arava, "users/arava");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertNotNull($session->load(User::class, "users/arava"));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanDeleteCmpXchgValue2(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession(self::clusterWideOptions());
            try {
                $user = new User();
                $user->setName("arava");
                $session->store($user, "users/arava");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->delete("users/arava");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $user = new User();
                $user->setName("arava-new");
                $session->store($user, "users/arava");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession(self::clusterWideOptions());
            try {
                $arava = $session->load(User::class, "users/arava");
                $arava->setName("new-new");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertEquals("new-new", $session->load(User::class, "users/arava")->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
