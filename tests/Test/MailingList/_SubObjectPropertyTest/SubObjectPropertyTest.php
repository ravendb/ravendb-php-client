<?php

namespace tests\RavenDB\Test\MailingList\_SubObjectPropertyTest;

use tests\RavenDB\RemoteTestBase;

class SubObjectPropertyTest extends RemoteTestBase
{
    public function testCanProjectProperly(): void
    {
        $store = $this->getDocumentStore();
        try {
            (new Sites_ByAdminData())->execute($store);

            $session = $store->openSession();
            try {
                foreach (["Users", "Admins", "Admins"] as $groupName) {
                    $admin = new AdminData();
                    $admin->setGroupName($groupName);
                    $admin->setStatus(SiteStatus::None);

                    $site = new SiteModel();
                    $site->setAdmin($admin);
                    $session->store($site);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $groups = $session->query(SiteModel::class, Sites_ByAdminData::class)
                    ->waitForNonStaleResults()
                    ->orderBy("Admin_GroupName")
                    ->selectFields(null, "Admin_GroupName")
                    ->distinct()
                    ->toList();

                $this->assertEquals(["Admins", "Users"], $groups);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
