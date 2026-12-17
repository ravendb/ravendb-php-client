<?php

namespace tests\RavenDB\Test\Querying\Core\_CanQueryOnLargeXmlTest;

use Ramsey\Uuid\Uuid;
use tests\RavenDB\RemoteTestBase;

class CanQueryOnLargeXmlTest extends RemoteTestBase
{
    public function testRemote(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $xml = "<?xml version=\"1.0\" encoding=\"utf-8\"?>\r\n<__Root__>\r\n  <_STD s=\"DateTime\" t=\"System.DateTime, mscorlib, Version=4.0.0.0, Culture=neutral, PublicKeyToken=b77a5c561934e089\" /> <dateTime xmlns=\"http://schemas.microsoft.com/2003/10/Serialization/\">2009-01-14T23:00:57.087Z</dateTime> </__Root__>";

                $items = $session->query(Item::class)
                    ->whereEquals("schemaFullName", Uuid::uuid4()->toString())
                    ->andAlso()
                    ->whereEquals("valueBlobString", $xml)
                    ->toList();

                $this->assertEmpty($items);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
