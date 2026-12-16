<?php

namespace tests\RavenDB\Test\Bugs\_AdHocProjectionsTest;

use RavenDB\Documents\Queries\QueryData;
use tests\RavenDB\RemoteTestBase;

class AdHocProjectionsTest extends RemoteTestBase
{
    public function testQueryCanProjectToADifferentModel(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $category = new Category();
                $category->setTitle("Category Title");

                $entity = new Entity();
                $entity->setId("1");
                $entity->setCategory($category);

                $session->store($entity);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                /** @var EntityViewModel $viewModel */
                $viewModel = $session->query(Entity::class)
                    ->waitForNonStaleResults()
                    ->selectFields(EntityViewModel::class, new QueryData(["id", "category.title"], ["id", "categoryTitle"]))
                    ->singleOrDefault();

                $this->assertNotNull($viewModel);
                $this->assertEquals("1", $viewModel->getId());
                $this->assertEquals("Category Title", $viewModel->getCategoryTitle());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
