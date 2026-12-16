<?php

namespace tests\RavenDB\Test\Bugs\_WhereUsingUnicodeTheTextEnteredShouldNotBeNormalizedTest;

use PHPUnit\Framework\Attributes\TestWith;
use tests\RavenDB\RemoteTestBase;

class WhereUsingUnicodeTheTextEnteredShouldNotBeNormalizedTest extends RemoteTestBase
{
    #[TestWith(["??????????"])]
    #[TestWith(["?????? ?????? ???????? ???????? ???? ???????????????"])]
    #[TestWith(["שלום עולם"])]
    public function testWhenUsingEmbedded(string $content): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (["item/1", "item/2"] as $id) {
                    $item = new UnicodeItem();
                    $item->setContent($content);
                    $session->store($item, $id);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession();
            try {
                $result = $session->query(UnicodeItem::class)
                    ->whereEquals("content", $content)
                    ->count();

                $this->assertEquals(2, $result);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
