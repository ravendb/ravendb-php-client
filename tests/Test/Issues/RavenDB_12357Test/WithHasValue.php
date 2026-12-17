<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12357Test;

class WithHasValue
{
    private ?bool $hasValue = null;
    private mixed $someProp = null;
    private ?string $docId = null;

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

    public function getDocId(): ?string
    {
        return $this->docId;
    }

    public function setDocId(?string $docId): void
    {
        $this->docId = $docId;
    }
}
