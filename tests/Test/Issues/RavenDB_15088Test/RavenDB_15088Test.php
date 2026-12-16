<?php

namespace tests\RavenDB\Test\Issues\RavenDB_15088Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_15088Test extends RemoteTestBase
{
    public function testQueryByDictionaryValues(): void
    {
        $store = $this->getDocumentStore();
        try {
            $ingredientId = "Ingredient/1";

            $session = $store->openSession();
            try {
                $ingredient = new CompositionIngredient();
                $ingredient->setIngredientId($ingredientId);

                $ration = new Ration();
                $ration->setComposition(["Composition/1" => $ingredient]);
                $session->store($ration);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $results = $session->query(Ration::class)
                    ->whereEquals("composition[].ingredientId", $ingredientId)
                    ->toList();
                $this->assertCount(1, $results);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
