<?php

namespace tests\RavenDB\UnitTest\Documents;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RavenDB\Documents\Session\Operations\StreamOperation;

class StreamOperationReadArrayItemsTest extends TestCase
{
    private const BODY = '{"Results":[{"Tag":"a}\"[{","Timestamp":"2024-01-01T00:00:00.0000000Z","Values":[1.0,2.0],"IsRollup":false},'
        . '{"Tag":"x\\\\","Timestamp":"2024-01-01T00:01:00.0000000Z","Values":[3.0],"IsRollup":false},'
        . '{"Tag":null,"Timestamp":"2024-01-01T00:02:00.0000000Z","Values":[{"Nested":[4]}],"IsRollup":false},]}';

    public static function chunkSizes(): array
    {
        return [[1], [2], [3], [7], [8192]];
    }

    #[DataProvider('chunkSizes')]
    public function testReadsItemsSplitAcrossChunksWithTrailingComma(int $chunkSize): void
    {
        $stream = fopen('php://memory', 'w+');
        fwrite($stream, self::BODY);
        rewind($stream);

        $items = iterator_to_array(StreamOperation::readArrayItems($stream, $chunkSize), false);

        $this->assertCount(3, $items);
        $this->assertEquals('a}"[{', $items[0]['Tag']);
        $this->assertEquals([1.0, 2.0], $items[0]['Values']);
        $this->assertEquals('x\\', $items[1]['Tag']);
        $this->assertNull($items[2]['Tag']);
        $this->assertEquals([['Nested' => [4]]], $items[2]['Values']);
    }

    public function testReadsEmptyResults(): void
    {
        $stream = fopen('php://memory', 'w+');
        fwrite($stream, '{"Results":[]}');
        rewind($stream);

        $this->assertCount(0, iterator_to_array(StreamOperation::readArrayItems($stream, 3), false));
    }
}
