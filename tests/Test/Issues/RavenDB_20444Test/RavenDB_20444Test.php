<?php

namespace tests\RavenDB\Test\Issues\RavenDB_20444Test;

use RavenDB\Documents\Queries\Explanation\Explanations;
use RavenDB\Documents\Session\OrderingType;
use tests\RavenDB\RemoteTestBase;

class RavenDB_20444Test extends RemoteTestBase
{
    public function testBoostingIsNotAppliedToCorrectSubclause(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $explanations = new Explanations();
                $query = $session->advanced()->documentQuery(Doc::class)
                    ->openSubclause()
                    ->search("strVal", "match")
                    ->andAlso()
                    ->openSubclause()
                    ->whereGreaterThanOrEqual("numVal", 0)
                    ->orElse()
                    ->whereEquals("numVal", null)
                    ->closeSubclause()
                    ->closeSubclause()
                    ->boost(0)
                    ->orderByScore()
                    ->orderByDescending("numVal", OrderingType::long())
                    ->includeExplanations(null, $explanations);

                $this->assertEquals(
                    "from 'Docs' where boost(search(strVal, \$p0) and (numVal >= \$p1 or numVal = \$p2), \$p3) order by score(), numVal as long desc include explanations()",
                    $query->toString()
                );
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
