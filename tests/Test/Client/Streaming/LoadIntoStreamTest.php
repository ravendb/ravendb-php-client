<?php

namespace tests\RavenDB\Test\Client\Streaming;

use RavenDB\Documents\DocumentStoreInterface;
use tests\RavenDB\Infrastructure\Entity\Employee;
use tests\RavenDB\RemoteTestBase;

class LoadIntoStreamTest extends RemoteTestBase
{
    public function testCanLoadByIdsIntoStream(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->insertData($store);

            $stream = fopen('php://memory', 'w+');
            $session = $store->openSession();
            try {
                $session->advanced()->loadIntoStream(['employees/1-A', 'employees/4-A', 'employees/7-A'], $stream);

                rewind($stream);
                $json = json_decode(stream_get_contents($stream), true);
                $results = $json['Results'];
                $this->assertCount(3, $results);

                $names = ['Aviv', 'Maxim', 'Michael'];
                foreach ($results as $result) {
                    $this->assertContains($result['firstName'], $names);
                    $names = array_values(array_diff($names, [$result['firstName']]));
                }
            } finally {
                $session->close();
                fclose($stream);
            }
        } finally {
            $store->close();
        }
    }

    public function testCanLoadStartingWithIntoStream(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->insertData($store);

            $stream = fopen('php://memory', 'w+');
            $session = $store->openSession();
            try {
                $session->advanced()->loadStartingWithIntoStream('employees/', $stream);

                rewind($stream);
                $json = json_decode(stream_get_contents($stream), true);
                $results = $json['Results'];
                $this->assertCount(7, $results);

                $names = ['Aviv', 'Iftah', 'Tal', 'Maxim', 'Karmel', 'Grisha', 'Michael'];
                foreach ($results as $result) {
                    $this->assertContains($result['firstName'], $names);
                    $names = array_values(array_diff($names, [$result['firstName']]));
                }
            } finally {
                $session->close();
                fclose($stream);
            }
        } finally {
            $store->close();
        }
    }

    private function insertData(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            foreach (['Aviv', 'Iftah', 'Tal', 'Maxim', 'Karmel', 'Grisha', 'Michael'] as $name) {
                $employee = new Employee();
                $employee->setFirstName($name);
                $session->store($employee);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
