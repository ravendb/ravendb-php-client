<?php

namespace tests\RavenDB\Test\Issues\RavenDB_17574Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_17574Test extends RemoteTestBase
{
    public function testDocument_query_with_projection_and_orderby_score_afterwards(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $query = $session->advanced()->documentQuery(Order::class)
                    ->selectFields(FreightAndCompany::class)
                    ->orderByScoreDescending();

                $this->assertEquals("from 'Orders' order by score() desc select freight, company", $query->toString());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
