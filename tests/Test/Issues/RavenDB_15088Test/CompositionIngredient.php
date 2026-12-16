<?php

namespace tests\RavenDB\Test\Issues\RavenDB_15088Test;

class CompositionIngredient
{
    private ?string $ingredientId = null;

    public function getIngredientId(): ?string
    {
        return $this->ingredientId;
    }

    public function setIngredientId(?string $ingredientId): void
    {
        $this->ingredientId = $ingredientId;
    }
}
