<?php

namespace tests\RavenDB\Documents\Operations\Indexes\IndexOperationsTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\SearchEngineType;
use RavenDB\Documents\Indexes\Vector\VectorEmbeddingType;
use RavenDB\Documents\Indexes\Vector\VectorOptionsFactory;

class UsersVectorIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();
        $this->map = "from user in docs.users select new { user.name, embedding = CreateVector(user.embedding) }";
        $this->setSearchEngineType(SearchEngineType::corax());
        $this->vector("embedding", fn(VectorOptionsFactory $factory) => $factory
            ->sourceEmbedding(VectorEmbeddingType::single())
            ->destinationEmbedding(VectorEmbeddingType::int8())
            ->dimensions(2)
            ->numberOfEdges(8)
            ->numberOfCandidates(16));
    }
}
