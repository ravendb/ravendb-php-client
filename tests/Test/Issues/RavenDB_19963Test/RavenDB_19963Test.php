<?php

namespace tests\RavenDB\Test\Issues\RavenDB_19963Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_19963Test extends RemoteTestBase
{
    public function testSearch(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $rql = $session->advanced()->documentQuery(Dto::class)
                    ->search("name", "*ion")
                    ->andAlso()->not()->search("name", "point")
                    ->toString();

                $this->assertEquals("from 'Dtos' where search(name, \$p0) and not search(name, \$p1)", $rql);

                $rql = $session->advanced()->documentQuery(Dto::class)
                    ->openSubclause()
                    ->search("name", "*ion")
                    ->orElse()->search("name", "whatever")
                    ->closeSubclause()
                    ->andAlso()->not()->search("name", "point")
                    ->toString();

                $this->assertEquals("from 'Dtos' where (search(name, \$p0) or search(name, \$p1)) and not search(name, \$p2)", $rql);

                $rql = $session->advanced()->documentQuery(Dto::class)
                    ->search("name", "*ion")
                    ->andAlso()->search("name", "whatever")
                    ->andAlso()->not()->search("name", "point")
                    ->toString();

                $this->assertEquals("from 'Dtos' where search(name, \$p0) and search(name, \$p1) and not search(name, \$p2)", $rql);

                $rql = $session->advanced()->documentQuery(Dto::class)
                    ->search("name", "*ion")
                    ->andAlso()->search("name", "point")
                    ->orElse()
                    ->openSubclause()
                    ->whereExists("name")
                    ->andAlso()->not()->search("name", "point")
                    ->closeSubclause()
                    ->toString();

                $this->assertEquals("from 'Dtos' where search(name, \$p0) and search(name, \$p1) or (exists(name) and not search(name, \$p2))", $rql);

                $rql = $session->advanced()->documentQuery(Dto::class)
                    ->search("name", "*ion")
                    ->andAlso()
                    ->openSubclause()
                    ->whereExists("description")
                    ->andAlso()->not()->search("description", "point")
                    ->closeSubclause()
                    ->toString();

                $this->assertEquals("from 'Dtos' where search(name, \$p0) and (exists(description) and not search(description, \$p1))", $rql);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
