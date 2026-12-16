<?php

namespace tests\RavenDB\Test\MailingList\_LongIdsTest;

use tests\RavenDB\RemoteTestBase;

class LongIdsTest extends RemoteTestBase
{
    public function testRemote(): void
    {
        $store = $this->getDocumentStore();
        try {
            $customer = new TestCustomer();
            $customer->setId("LoremipsumdolorsitametconsecteturadipiscingelitPraesentlobortisconguecursusCurabiturconvallisnuncmattisliberomolestieidiaculismagnaimperdietDuisnecenimsednislvestibulumvulputateDonecnuncarcumolestieeutinciduntacfermentumpretiumestAeneannoncondimentumorciDonecsitametanteerossedgravidaestQuisqueturpismaurisplaceratsedaliquamidgravidasednislIntegermetusleoultriciesegetiaculisnonporttitornonlacusProinegetfringillalectusCrasfeugiatloremaauctoregestasmienimpulvinarsemquisbibendumloremvelitnonnullaDonecultriciesfe");

            $session = $store->openSession();
            try {
                $session->store($customer);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $actual = $session->query(TestCustomer::class)
                    ->waitForNonStaleResults()
                    ->toList();

                $this->assertCount(1, $actual);
                $this->assertEquals($customer->getId(), $actual[0]->getId());
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertNotNull($session->load(TestCustomer::class, $customer->getId()));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
