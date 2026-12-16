<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3973Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_3973Test extends RemoteTestBase
{
    public function testVerifyNegateQueryOptimization(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                for ($caseId = 3; $caseId < 7; $caseId++) {
                    $entity = new Entity3973();
                    $entity->setOrganizationId(1);
                    $entity->setHistoryCode(2);
                    $entity->setCaseId($caseId);
                    $session->store($entity);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            (new EntityIndex())->execute($store);

            $cases = [
                ['((organizationId = $p0 and historyCode = $p1) and caseId != $p2)', [1, 2, 5], [3, 4, 6]],
                ['((organizationId = $p0 and caseId != $p1)) and historyCode = $p2', [1, 5, 2], [3, 4, 6]],
                ['((caseId != $p0 and organizationId = $p1)) and historyCode = $p2', [5, 1, 2], [3, 4, 6]],
                ['organizationId = $p0 or ((historyCode = $p1 and caseId != $p2))', [1, 2, 5], [3, 4, 5, 6]],
                ['organizationId = $p0 or ((caseId != $p1 and historyCode = $p2))', [1, 5, 2], [3, 4, 5, 6]],
                ['caseId != $p0 or (organizationId = $p1 and historyCode = $p2)', [5, 1, 2], [3, 4, 5, 6]],
                ['(organizationId = $p0 and historyCode = $p1) or caseId != $p2', [1, 2, 5], [3, 4, 5, 6]],
                ['((organizationId = $p0 and caseId != $p1)) or historyCode = $p2', [1, 5, 2], [3, 4, 5, 6]],
                ['((caseId != $p0 and organizationId = $p1)) or historyCode = $p2', [5, 1, 2], [3, 4, 5, 6]],
                ['(organizationId = $p0 and caseId = $p1) and (caseId != $p2 or historyCode = $p3)', [1, 3, 5, 2], [3]],
                ['(organizationId = $p0 or caseId = $p1) and ((caseId != $p2 and historyCode = $p3))', [1, 3, 5, 2], [3, 4, 6]],
                ['(caseId != $p0 and caseId != $p1)', [3, 5], [4, 6]],
                ['caseId != $p0 or caseId != $p1', [3, 5], [3, 4, 5, 6]],
                ['(((caseId != $p0 and caseId != $p1)) and caseId != $p2)', [3, 5, 6], [4]],
            ];

            $session = $store->openSession();
            try {
                foreach ($cases as [$where, $parameters, $expectedCaseIds]) {
                    $query = $session->advanced()
                        ->rawQuery(Entity3973::class, "from index 'EntityIndex' where " . $where)
                        ->waitForNonStaleResults();
                    foreach ($parameters as $i => $value) {
                        $query->addParameter("p" . $i, $value);
                    }

                    $caseIds = array_map(fn(Entity3973 $e) => $e->getCaseId(), $query->toList());
                    sort($caseIds);

                    $this->assertEquals($expectedCaseIds, $caseIds, $where);
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
