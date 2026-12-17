<?php

namespace tests\RavenDB\Test\Querying\Linq\_DynamicQueriesWithStaticIndexesTest;

class Bar
{
    private ?array $someDictionary = null;
    private ?array $someOtherDictionary = null;

    public function getSomeDictionary(): ?array
    {
        return $this->someDictionary;
    }

    public function setSomeDictionary(?array $someDictionary): void
    {
        $this->someDictionary = $someDictionary;
    }

    public function getSomeOtherDictionary(): ?array
    {
        return $this->someOtherDictionary;
    }

    public function setSomeOtherDictionary(?array $someOtherDictionary): void
    {
        $this->someOtherDictionary = $someOtherDictionary;
    }
}
