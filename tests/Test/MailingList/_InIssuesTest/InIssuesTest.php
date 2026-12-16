<?php

namespace tests\RavenDB\Test\MailingList\_InIssuesTest;

use tests\RavenDB\RemoteTestBase;

class InIssuesTest extends RemoteTestBase
{
    public function testCanQueryProperly(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $keys = [
                    "catalog/domaines-barons-de-rothschild-lafite-2010-val-lours-cabernet-sauvignon-syrah-pays-doc",
                    "catalog/giesen-2010-riesling-marlborough",
                    "catalog/foris-2009-dry-gewurztraminer-rogue-valley",
                    "catalog/trefethen-2005-reserve-cabernet-sauvignon-oak-knoll",
                    "catalog/giesen-2010-the-brothers-sauvignon-blanc-marlborough",
                    "catalog/foris-2009-maple-ranch-pinot-noir-rogue-valley",
                    "catalog/domaines-barons-de-rothschild-lafite-2010-val-lours-chardonnay-pays-doc"
                ];

                foreach ($keys as $key) {
                    $item = new Item();
                    $item->setKey($key);
                    $session->store($item);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $partialKeys = [
                    "catalog/domaines-barons-de-rothschild-lafite-2010-val-lours-cabernet-sauvignon-syrah-pays-doc",
                    "catalog/giesen-2010-riesling-marlborough",
                    "catalog/foris-2009-dry-gewurztraminer-rogue-valley",
                    "catalog/trefethen-2005-reserve-cabernet-sauvignon-oak-knoll",
                ];

                $results = $session->query(Item::class)
                    ->waitForNonStaleResults()
                    ->whereIn("key", $partialKeys)
                    ->toList();

                $resultKeys = array_map(fn(Item $x) => $x->getKey(), $results);
                foreach ($partialKeys as $partialKey) {
                    $this->assertContains($partialKey, $resultKeys);
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
