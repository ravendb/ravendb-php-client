<?php

namespace tests\RavenDB\Test\MailingList\_CompoundOrQueryWithOrderByDescendingTest;

use DateTime;
use RavenDB\Documents\DocumentStoreInterface;
use tests\RavenDB\RemoteTestBase;

class CompoundOrQueryWithOrderByDescendingTest extends RemoteTestBase
{
    public function testThreeOrClausesWorks(): void
    {
        $this->assertOrClausesMatchBothDocs(["itemListOne", "itemListTwo", "itemListThree"]);
    }

    public function testFourOrClausesFails(): void
    {
        $this->assertOrClausesMatchBothDocs(["itemListOne", "itemListTwo", "itemListThree", "itemListFour"]);
    }

    private function assertOrClausesMatchBothDocs(array $lists): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeDocs($store);

            $session = $store->openSession();
            try {
                $query = $session->query(MyDoc::class)
                    ->whereEquals("foo", "monkey")
                    ->andAlso()
                    ->openSubclause();

                foreach ($lists as $i => $list) {
                    if ($i > 0) {
                        $query->orElse();
                    }
                    $query->whereEquals($list . "[].myProp", "A");
                }

                $res = $query
                    ->closeSubclause()
                    ->orderByDescending("createdDate")
                    ->toList();

                $this->assertCount(2, $res);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storeDocs(DocumentStoreInterface $store): void
    {
        $item = new Item();
        $item->setMyProp("A");
        $itemList = [$item];

        $session = $store->openSession();
        try {
            for ($i = 0; $i < 2; $i++) {
                $doc = new MyDoc();
                $doc->setFoo("monkey");
                $doc->setCreatedDate(new DateTime());
                $doc->setItemListOne($itemList);
                $doc->setItemListTwo($itemList);
                $doc->setItemListThree($itemList);
                $doc->setItemListFour($itemList);
                $session->store($doc);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
