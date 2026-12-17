<?php

namespace tests\RavenDB\Test\Querying\Core\_FilteringTest;

use tests\RavenDB\RemoteTestBase;
use tests\RavenDB\Test\Querying\Core\Entities\Company;
use tests\RavenDB\Test\Querying\Core\Entities\Contact;

class FilteringTest extends RemoteTestBase
{
    public function testBasicFiltering(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $contact1 = new Contact();
                $contact1->setFirstName("First Expression Name");
                $contact2 = new Contact();
                $contact2->setFirstName("Expression First Name");
                $contact3 = new Contact();
                $contact3->setFirstName("First Name");
                $session->store($contact1);
                $session->store($contact2);
                $session->store($contact3);

                foreach (["Company1" => [$contact1, $contact2, $contact3], "Company2" => [$contact1, $contact2], "Company3" => [$contact3]] as $name => $contacts) {
                    $company = new Company();
                    $company->setName($name);
                    $company->setContacts($contacts);
                    $session->store($company);
                }
                $session->saveChanges();

                $companies = $session->query(Company::class)
                    ->whereEquals("contacts[].firstName", "First Name")
                    ->toList();

                $this->assertCount(2, $companies);
                $contactCounts = array_map(fn(Company $c) => count($c->getContacts()), $companies);
                $this->assertContains(3, $contactCounts);
                $this->assertContains(1, $contactCounts);

                $companies = $session->query(Company::class)
                    ->whereIn("name", ["Company1", "Company3"])
                    ->toList();

                $this->assertCount(2, $companies);
                $names = array_map(fn(Company $c) => $c->getName(), $companies);
                $this->assertContains("Company1", $names);
                $this->assertContains("Company3", $names);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
