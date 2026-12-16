<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Smuggler\DatabaseSmugglerExportOptions;
use RavenDB\Documents\Smuggler\DatabaseSmugglerImportOptions;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_23487Test extends RemoteTestBase
{
    public function testExportToStreamCanBeImportedIntoAnotherDatabase(): void
    {
        $src = $this->getDocumentStore('smuggler');
        try {
            $dest = $this->getDocumentStore('smuggler');
            try {
                $session = $src->openSession();
                try {
                    $user = new User();
                    $user->setName('Bob');
                    $session->store($user, 'users/1');
                    $session->saveChanges();
                } finally {
                    $session->close();
                }

                $stream = fopen('php://memory', 'w+b');
                try {
                    $exportOperation = $src->smuggler()->export(new DatabaseSmugglerExportOptions(), $stream);
                    $exportOperation->waitForCompletion(30);
                    rewind($stream);

                    $importOperation = $dest->smuggler()->import(new DatabaseSmugglerImportOptions(), $stream);
                    $importOperation->waitForCompletion(30);
                } finally {
                    fclose($stream);
                }

                $session = $dest->openSession();
                try {
                    $imported = $session->load(User::class, 'users/1');
                    $this->assertNotNull($imported);
                    $this->assertEquals('Bob', $imported->getName());
                } finally {
                    $session->close();
                }
            } finally {
                $dest->close();
            }
        } finally {
            $src->close();
        }
    }
}
