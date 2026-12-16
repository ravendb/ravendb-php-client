<?php

namespace tests\RavenDB\Test\Issues\RavenDB_14589Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_14589Test extends RemoteTestBase
{
    public function testCanGetUpdatesCounterValueUsingInclude(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new User(), "users/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            for ($i = 0; $i < 3; $i++) {
                $session = $store->openSession();
                try {
                    $doc = $session->load(User::class, "users/1", function ($include) {
                        $include->includeCounter("requests");
                    });
                    $val = $session->countersFor($doc)->get("requests") ?? 0;
                    $this->assertEquals($i, $val);
                    $session->countersFor($doc)->increment("requests");
                    $session->saveChanges();
                } finally {
                    $session->close();
                }
            }
        } finally {
            $store->close();
        }
    }

    public function testCanGetUpdatesCounterValueUsingInclude_UsingQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $user = new User();
                $user->setActive(true);
                $session->store($user, "users/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $queries = [
                "requests" => "from @all_docs include counters('requests')",
                "requests2" => "from @all_docs where active = true include counters('requests2')"
            ];

            foreach ($queries as $counter => $rql) {
                for ($i = 0; $i < 3; $i++) {
                    $session = $store->openSession();
                    try {
                        $docs = $session->advanced()->rawQuery(User::class, $rql)->toList();
                        foreach ($docs as $doc) {
                            $val = $session->countersFor($doc)->get($counter) ?? 0;
                            $this->assertEquals($i, $val);
                            $session->countersFor($doc)->increment($counter);
                            $session->saveChanges();
                        }
                    } finally {
                        $session->close();
                    }
                }
            }
        } finally {
            $store->close();
        }
    }
}
