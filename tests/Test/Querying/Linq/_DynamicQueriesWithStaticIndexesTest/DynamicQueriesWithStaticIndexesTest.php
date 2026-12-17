<?php

namespace tests\RavenDB\Test\Querying\Linq\_DynamicQueriesWithStaticIndexesTest;

use RavenDB\Documents\Indexes\IndexConfiguration;
use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Operations\Indexes\PutIndexesOperation;
use RavenDB\Documents\Session\DocumentSessionInterface;
use tests\RavenDB\RemoteTestBase;

class DynamicQueriesWithStaticIndexesTest extends RemoteTestBase
{
    public function testDynamicQueryWillInterpretFieldNamesProperly(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $this->storeFoo($session, 'Some Data', ['KeyOne' => 'ValueOne', 'KeyTwo' => 'ValueTwo'], null);
                $this->storeFoo($session, 'Some More Data', null, null);
                $this->storeFoo($session, 'Some Even More Data', ['KeyThree' => 'ValueThree'], null);
                $this->storeFoo($session, 'Some Even More Data', null, ['KeyFour' => 'ValueFour']);
                $session->saveChanges();

                $configuration = new IndexConfiguration();
                $configuration->offsetSet('Indexing.Static.SearchEngineType', 'Lucene');

                $indexDefinition = new IndexDefinition();
                $indexDefinition->setName('Foos/TestDynamicQueries');
                $indexDefinition->setConfiguration($configuration);
                $indexDefinition->setMaps([
                    'from doc in docs.Foos
                        from docBarSomeOtherDictionaryItem in ((IEnumerable<dynamic>)doc.bar.someOtherDictionary).DefaultIfEmpty()
                        from docBarSomeDictionaryItem in ((IEnumerable<dynamic>)doc.bar.someDictionary).DefaultIfEmpty()
                        select new
                        {
                            Bar_SomeOtherDictionary_Value = docBarSomeOtherDictionaryItem.Value,
                            Bar_SomeOtherDictionary_Key = docBarSomeOtherDictionaryItem.Key,
                            Bar_SomeDictionary_Value = docBarSomeDictionaryItem.Value,
                            Bar_SomeDictionary_Key = docBarSomeDictionaryItem.Key,
                            Bar = doc.bar
                        }'
                ]);
                $store->maintenance()->send(new PutIndexesOperation($indexDefinition));

                $result = $session->query(Foo::class, 'Foos/TestDynamicQueries')
                    ->waitForNonStaleResults()
                    ->openSubclause()
                        ->whereEquals('Bar_SomeDictionary_Key', 'KeyOne')
                        ->andAlso()
                        ->whereEquals('Bar_SomeDictionary_Value', 'ValueOne')
                    ->closeSubclause()
                    ->orElse()
                    ->openSubclause()
                        ->whereEquals('Bar_SomeOtherDictionary_Key', 'KeyFour')
                        ->andAlso()
                        ->whereEquals('Bar_SomeOtherDictionary_Value', 'ValueFour')
                    ->closeSubclause()
                    ->orElse()
                    ->whereEquals('Bar', null)
                    ->toList();

                $this->assertCount(3, $result);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storeFoo(DocumentSessionInterface $session, string $someProperty, ?array $someDictionary, ?array $someOtherDictionary): void
    {
        $foo = new Foo();
        $foo->setSomeProperty($someProperty);
        if ($someDictionary !== null || $someOtherDictionary !== null) {
            $bar = new Bar();
            $bar->setSomeDictionary($someDictionary);
            $bar->setSomeOtherDictionary($someOtherDictionary);
            $foo->setBar($bar);
        }
        $session->store($foo);
    }
}
