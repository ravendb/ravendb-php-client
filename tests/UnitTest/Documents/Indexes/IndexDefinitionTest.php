<?php

namespace tests\RavenDB\UnitTest\Documents\Indexes;

use PHPUnit\Framework\TestCase;
use RavenDB\Constants\DocumentsIndexingFields;
use RavenDB\Documents\Indexes\FieldIndexing;
use RavenDB\Documents\Indexes\FieldStorage;
use RavenDB\Documents\Indexes\FieldTermVector;
use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Indexes\IndexFieldOptions;
use RavenDB\Documents\Indexes\Vector\VectorOptions;

class IndexDefinitionTest extends TestCase
{
    public function testRemoveDefaultValuesDropsFieldsWithOnlyDefaults(): void
    {
        $allDefaults = new IndexFieldOptions();
        $allDefaults->setStorage(FieldStorage::no());
        $allDefaults->setIndexing(FieldIndexing::default());
        $allDefaults->setTermVector(FieldTermVector::no());
        $allDefaults->setSuggestions(false);
        $allDefaults->setAnalyzer(" ");

        $stored = new IndexFieldOptions();
        $stored->setStorage(FieldStorage::yes());
        $stored->setIndexing(FieldIndexing::default());

        $vector = new IndexFieldOptions();
        $vector->setVector(new VectorOptions());

        $definition = new IndexDefinition();
        $definition->setFields(["a" => $allDefaults, "b" => $stored, "c" => $vector]);
        $definition->removeDefaultValues();

        $this->assertEquals(["b", "c"], array_keys($definition->getFields()->getArrayCopy()));
        $this->assertNull($stored->getIndexing());
        $this->assertTrue($stored->getStorage()->isYes());

        $definition->setFields([DocumentsIndexingFields::ALL_FIELDS => clone $allDefaults, "a" => clone $allDefaults]);
        $definition->removeDefaultValues();

        $this->assertCount(2, $definition->getFields());
    }
}
