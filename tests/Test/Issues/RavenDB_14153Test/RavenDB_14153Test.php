<?php

namespace tests\RavenDB\Test\Issues\RavenDB_14153Test;

use RavenDB\Documents\Operations\PatchOperation;
use RavenDB\Documents\Operations\PatchRequest;
use tests\RavenDB\RemoteTestBase;

class RavenDB_14153Test extends RemoteTestBase
{
    public function testPatchingShouldSentListArgumentAsJsonArray(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $team = new Team();
                $team->setCaptains([]);
                $session->store($team, "teams/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $patchRequest = PatchRequest::forScript("this.captains = args.captains");
            $patchRequest->setValues(["captains" => ["a", "b", "c"]]);
            $store->operations()->send(new PatchOperation("teams/1", null, $patchRequest));

            $session = $store->openSession();
            try {
                $entity = $session->load(null, "teams/1");
                $this->assertSame(["a", "b", "c"], $entity->captains);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
