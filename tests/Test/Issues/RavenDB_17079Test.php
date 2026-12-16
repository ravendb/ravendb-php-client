<?php

namespace tests\RavenDB\Test\Issues;

use tests\RavenDB\Infrastructure\Entity\Employee;
use tests\RavenDB\RemoteTestBase;

class RavenDB_17079Test extends RemoteTestBase
{
    public function testShouldReturnAppropriateNumberOfAttachmentsAfterDeletion(): void
    {
        $store = $this->getDocumentStore();
        try {
            $employee = new Employee();
            $employee->setId("One");

            $session = $store->openSession();
            try {
                $session->store($employee);
                $session->advanced()->attachments()->store($employee, "file1", "1", "text/plain");
                $session->advanced()->attachments()->store($employee, "file2", "2", "text/plain");
                $session->advanced()->attachments()->store($employee, "file3", "3", "text/plain");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $employee = $session->load(Employee::class, "One");
                $this->assertCount(3, $session->advanced()->attachments()->getNames($employee));

                $session->advanced()->attachments()->delete($employee, "file3");
                $session->saveChanges();

                $this->assertCount(2, $session->advanced()->attachments()->getNames($employee));
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $employee = $session->load(Employee::class, "One");
                $this->assertCount(2, $session->advanced()->attachments()->getNames($employee));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
