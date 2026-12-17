<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12358Test;

class WithHasValue
{
    private ?bool $hasValue = null;
    private mixed $someProp = null;

    public function getHasValue(): ?bool
    {
        return $this->hasValue;
    }

    public function setHasValue(?bool $hasValue): void
    {
        $this->hasValue = $hasValue;
    }

    public function getSomeProp(): mixed
    {
        return $this->someProp;
    }

    public function setSomeProp(mixed $someProp): void
    {
        $this->someProp = $someProp;
    }
}
