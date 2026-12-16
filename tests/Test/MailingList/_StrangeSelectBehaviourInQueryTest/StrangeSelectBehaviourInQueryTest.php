<?php

namespace tests\RavenDB\Test\MailingList\_StrangeSelectBehaviourInQueryTest;

use RavenDB\Documents\Queries\QueryData;
use tests\RavenDB\RemoteTestBase;

class StrangeSelectBehaviourInQueryTest extends RemoteTestBase
{
    public function testSelectUsingRegularQueryShouldCreateSelectListItem(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (["Apples", "Pears", "Grapes"] as $name) {
                    $group = new TestCommodityGroup();
                    $group->setName($name);
                    $session->store($group);
                }
                $session->saveChanges();

                /** @var SelectListItem[] $query */
                $query = $session->query(TestCommodityGroup::class)
                    ->waitForNonStaleResults()
                    ->selectFields(SelectListItem::class, new QueryData(["name", "name"], ["value", "text"]))
                    ->toList();

                $this->assertNotEmpty($query);
                foreach ($query as $selectListItem) {
                    $this->assertNotNull($selectListItem->getValue());
                    $this->assertNotNull($selectListItem->getText());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
