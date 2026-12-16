<?php

namespace tests\RavenDB\Test\Issues\RavenDB_17597Test;

use PHPUnit\Framework\TestCase;
use RavenDB\Documents\DataArchival\ArchivedDataProcessingBehavior;
use RavenDB\Documents\Indexes\AdditionalAssembly;
use RavenDB\Documents\Indexes\FieldIndexing;
use RavenDB\Documents\Indexes\FieldStorage;
use RavenDB\Documents\Indexes\FieldTermVector;
use RavenDB\Documents\Indexes\IndexConfiguration;
use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Indexes\IndexDefinitionCompareDifferences;
use RavenDB\Documents\Indexes\IndexDeploymentMode;
use RavenDB\Documents\Indexes\IndexFieldOptions;
use RavenDB\Documents\Indexes\IndexLockMode;
use RavenDB\Documents\Indexes\IndexPriority;
use RavenDB\Documents\Indexes\IndexSourceType;
use RavenDB\Documents\Indexes\IndexState;
use RavenDB\Documents\Indexes\IndexType;
use RavenDB\Documents\Indexes\Spatial\SpatialOptions;
use RavenDB\Type\StringSet;
use ReflectionClass;

class RavenDB_17597Test extends TestCase
{
    public function testCopyToIndexDefinitionWorksProperly(): void
    {
        $a = $this->getNonDefaultIndexDefinition();

        $defaultIndexDefinition = new IndexDefinition();

        $this->assertEquals(IndexDefinitionCompareDifferences::ALL, $defaultIndexDefinition->compare($a));

        $properties = 0;
        for ($class = new ReflectionClass(IndexDefinition::class); $class !== false; $class = $class->getParentClass()) {
            $properties += count($class->getProperties(\ReflectionProperty::IS_PRIVATE));
        }
        $differences = count((new ReflectionClass(IndexDefinitionCompareDifferences::class))->getConstants());

        // name, patternReferencesCollectionName, patternForOutputReduceToCollectionReferences, reduceOutputIndex,
        // outputReduceToCollection, type and sourceType have no difference flag; NONE, ALL and REINDEX_REQUIRED_MASK are not flags
        $this->assertEquals($differences - 3, $properties - 7);

        $b = new IndexDefinition();
        $a->copyTo($b);

        $this->assertEquals(IndexDefinitionCompareDifferences::NONE, $b->compare($a));
    }

    private function getNonDefaultIndexDefinition(): IndexDefinition
    {
        $configuration = new IndexConfiguration();
        $configuration["key1"] = "val1";
        $configuration["key2"] = "val2";

        $usings = StringSet::fromArray(["xx", "yy"]);
        $asm1 = AdditionalAssembly::fromNuGet("g", "123", "http://www.google.com", $usings);
        $asm2 = AdditionalAssembly::fromNuGet("e", "123", "http://www.ebay.com", $usings);

        $definition = new IndexDefinition();
        $definition->setName("a");
        $definition->setPriority(IndexPriority::high());
        $definition->setState(IndexState::error());
        $definition->setLockMode(IndexLockMode::lockedError());
        $definition->setReduce("abc");
        $definition->setSourceType(IndexSourceType::counters());
        $definition->setType(IndexType::javaScriptMapReduce());
        $definition->setOutputReduceToCollection("abcd");
        $definition->setReduceOutputIndex(12345);
        $definition->setPatternForOutputReduceToCollectionReferences("abcde");
        $definition->setPatternReferencesCollectionName("abcdef");
        $definition->setDeploymentMode(IndexDeploymentMode::rolling());
        $definition->setAdditionalSources(["a" => "A", "b" => "B"]);
        $definition->setAdditionalAssemblies([$asm1, $asm2]);
        $definition->setMaps(["m1", "m2"]);
        $definition->setFields([
            "x" => $this->fieldOptions("x1", 1, 2),
            "y" => $this->fieldOptions("y1", 2, 3),
        ]);
        $definition->setConfiguration($configuration);
        $definition->setCompoundFields([["Name", "Age"]]);
        $definition->setArchivedDataProcessingBehavior(ArchivedDataProcessingBehavior::excludeArchived());
        $definition->setSchemaDefinitions(["Users" => "{ 'type': 'object', 'properties': { 'Name': { 'type': 'string' } } }"]);

        return $definition;
    }

    private function fieldOptions(string $analyzer, float $maxX, int $maxTreeLevel): IndexFieldOptions
    {
        $spatial = new SpatialOptions();
        $spatial->setMaxX($maxX);
        $spatial->setMaxTreeLevel($maxTreeLevel);

        $options = new IndexFieldOptions();
        $options->setAnalyzer($analyzer);
        $options->setSpatial($spatial);
        $options->setSuggestions(false);
        $options->setIndexing(FieldIndexing::exact());
        $options->setStorage(FieldStorage::no());
        $options->setTermVector(FieldTermVector::withPositions());

        return $options;
    }
}
