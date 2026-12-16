<?php

namespace tests\RavenDB\Test\Issues\RavenDB_17418Test;

use DateTime;
use RavenDB\Utils\DateUtils;
use tests\RavenDB\RemoteTestBase;

class RavenDB_17418Test extends RemoteTestBase
{
    public function testCanStreamTimeSeriesProjection(): void
    {
        $this->runTest(<<<'RQL'
            declare timeseries welliba(o)
            {
                from o.Welliba between $start and $end
                group by '1 days'
                select avg()
            }

            declare function strip(ts)
            {
                var n  = {};
                var len = ts.Results.length;
                for(var i = 0 ; i < len; i++){
                    n[ts.Results[i].From] = ts.Results[i].Average[0];
                }
                ts.Results = n;
                return ts;
            }
            from Subjects as s
            where s.labels[].labelId all in ($l1, $l2)
            select strip(welliba(s))
            RQL);
    }

    public function testCanStreamTimeSeriesProjectionAndUseCountPropertyInProjection(): void
    {
        $this->runTest(<<<'RQL'
            declare timeseries welliba(o)
            {
                from o.Welliba between $start and $end
                group by '1 days'
                select avg()
            }

            declare function strip(ts)
            {
                var n  = {};
                var len = ts.Results.Count;
                for(var i = 0 ; i < len; i++){
                    n[ts.Results[i].From] = ts.Results[i].Average[0];
                }
                ts.Results = n;
                return ts;
            }
            from Subjects as s
            where s.labels[].labelId all in ($l1, $l2)
            select strip(welliba(s))
            RQL);
    }

    private function runTest(string $rawQuery): void
    {
        $store = $this->getDocumentStore();
        try {
            $startDate = new DateTime('today');

            $session = $store->openSession();
            try {
                $subject = new Subject();
                $subject->labels = [new Label('Active', 'labels/1'), new Label('Running', 'labels/2')];
                $session->store($subject);
                for ($i = 0; $i < 100; $i++) {
                    $session->timeSeriesFor($subject, 'Welliba')->append(DateUtils::addHours($startDate, $i), $i);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $query = $session->advanced()->rawQuery(MyTimeSeriesResult::class, $rawQuery)
                    ->addParameter('start', $startDate)
                    ->addParameter('end', DateUtils::addMonths($startDate, 1))
                    ->addParameter('l1', 'labels/1')
                    ->addParameter('l2', 'labels/2');

                $this->assertNotEmpty($query->toList());

                $hasResults = false;
                foreach ($session->advanced()->stream($query) as $result) {
                    $hasResults = true;
                }
                $this->assertTrue($hasResults);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
