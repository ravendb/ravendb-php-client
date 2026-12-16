<?php

namespace tests\RavenDB\Test\Client\Streaming;

use DateTime;
use DateTimeZone;
use RavenDB\Utils\DateUtils;
use tests\RavenDB\Infrastructure\Entity\Company;
use tests\RavenDB\RemoteTestBase;
use tests\RavenDB\Test\Client\Streaming\_TimeSeriesIndexStreamTest\MyTsIndex;
use tests\RavenDB\Test\Client\Streaming\_TimeSeriesIndexStreamTest\MyTsIndexResult;

class TimeSeriesIndexStreamTest extends RemoteTestBase
{
    public function testBasicMapIndex(): void
    {
        $store = $this->getDocumentStore();
        try {
            $today = new DateTime('today', new DateTimeZone('UTC'));

            $session = $store->openSession();
            try {
                $company = new Company();
                $session->store($company, 'companies/1');
                $ts = $session->timeSeriesFor($company, 'HeartRate');
                for ($i = 0; $i < 10; $i++) {
                    $ts->append(DateUtils::addMinutes($today, $i), [$i], 'tag');
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            (new MyTsIndex())->execute($store);
            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $i = 0;
                foreach ($session->advanced()->stream($session->query(MyTsIndexResult::class, MyTsIndex::class)) as $streamResult) {
                    /** @var MyTsIndexResult $result */
                    $result = $streamResult->getDocument();
                    $this->assertEquals(DateUtils::addMinutes($today, $i), $result->timestamp);
                    $this->assertEquals($i, $result->heartBeat);
                    $this->assertEquals('companies/1', $result->user);
                    $i++;
                }
                $this->assertEquals(10, $i);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
