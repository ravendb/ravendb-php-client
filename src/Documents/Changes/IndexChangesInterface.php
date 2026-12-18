<?php

namespace RavenDB\Documents\Changes;

interface IndexChangesInterface
{
    public function forIndex(string $indexName): ChangesObservableInterface;

    public function forAllIndexes(): ChangesObservableInterface;
}
