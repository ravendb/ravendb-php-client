<?php

namespace RavenDB\Documents\Session\Operations;

use Generator;
use RavenDB\Documents\Commands\QueryStreamCommand;
use RavenDB\Documents\Commands\StreamCommand;
use RavenDB\Documents\Commands\StreamResultResponse;
use RavenDB\Documents\Queries\IndexQuery;
use RavenDB\Documents\Session\InMemoryDocumentSessionOperations;
use RavenDB\Documents\Session\StreamQueryStatistics;
use RavenDB\Exceptions\Documents\Indexes\IndexDoesNotExistException;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Exceptions\UnsupportedOperationException;
use RavenDB\Primitives\NetISO8601Utils;

class StreamOperation
{
    private const JSONL_FORMAT = 'jsonl';

    protected InMemoryDocumentSessionOperations $session;
    private ?StreamQueryStatistics $statistics;
    private bool $isQueryStream = false;

    public function __construct(InMemoryDocumentSessionOperations $session, ?StreamQueryStatistics $statistics = null)
    {
        $this->session = $session;
        $this->statistics = $statistics;
    }

    public function createRequest(IndexQuery $query, bool $jsonLines = true): QueryStreamCommand
    {
        $this->isQueryStream = true;

        if ($query->isWaitForNonStaleResults()) {
            throw new UnsupportedOperationException(
                'Since stream() does not wait for indexing (by design), streaming query with waitForNonStaleResults is not supported.'
            );
        }

        $this->session->incrementRequestCount();

        return new QueryStreamCommand($this->session->getConventions(), $query, $jsonLines ? self::JSONL_FORMAT : null);
    }

    public function createRequestForStartsWith(
        ?string $startsWith,
        ?string $matches,
        int $start,
        int $pageSize,
        ?string $exclude,
        ?string $startAfter = null
    ): StreamCommand {
        return self::createStreamCommand($startsWith, $matches, $start, $pageSize, $exclude, $startAfter, self::JSONL_FORMAT);
    }

    public static function createStreamCommand(
        ?string $startsWith,
        ?string $matches,
        int $start,
        int $pageSize,
        ?string $exclude,
        ?string $startAfter = null,
        ?string $format = null
    ): StreamCommand {
        $parameters = array_filter([
            'startsWith' => $startsWith,
            'matches' => $matches,
            'exclude' => $exclude,
            'startAfter' => $startAfter,
            'format' => $format,
        ], fn($value) => $value !== null);

        if ($start != 0) {
            $parameters['start'] = $start;
        }
        if ($pageSize != PHP_INT_MAX) {
            $parameters['pageSize'] = $pageSize;
        }

        return new StreamCommand('streams/docs?' . http_build_query($parameters, '', '&', PHP_QUERY_RFC3986));
    }

    public function ensureIsAcceptable(?string $indexName, ?StreamResultResponse $result): void
    {
        if ($result === null && $indexName !== null) {
            throw new IndexDoesNotExistException('Index ' . $indexName . ' does not exist');
        }
    }

    /**
     * Reads the query statistics before returning, so they are filled before the first item is consumed.
     *
     * @return Generator<array>
     */
    public function setResult(?StreamResultResponse $response): Generator
    {
        if ($response === null) {
            throw new IndexDoesNotExistException('The index does not exists, failed to stream results');
        }

        $lines = $this->readItems($response->getStream());

        if ($this->isQueryStream) {
            $this->fillStatistics($lines->current());
            $lines->next();
        }

        return $this->yieldItems($response, $lines);
    }

    /**
     * @param resource $stream
     */
    protected function readItems($stream): Generator
    {
        return self::readJsonLines($stream);
    }

    private function fillStatistics(?array $line): void
    {
        if (!is_array($line) || !array_key_exists('Stats', $line)) {
            throw new IllegalStateException('Expected query statistics in the stream, got: ' . json_encode($line));
        }

        if ($this->statistics === null) {
            return;
        }

        $stats = $line['Stats'];
        $this->statistics->setIndexName($stats['IndexName'] ?? null);
        $this->statistics->setStale($stats['IsStale'] ?? false);
        $this->statistics->setTotalResults($stats['TotalResults'] ?? 0);
        $this->statistics->setResultEtag($stats['ResultEtag'] ?? 0);
        if (!empty($stats['IndexTimestamp'])) {
            $this->statistics->setIndexTimestamp(NetISO8601Utils::fromString($stats['IndexTimestamp']));
        }
    }

    private function yieldItems(StreamResultResponse $response, Generator $lines): Generator
    {
        try {
            for (; $lines->valid(); $lines->next()) {
                $line = $lines->current();
                if (!$this->isQueryStream) {
                    yield $line;
                    continue;
                }

                if (!array_key_exists('Item', $line)) {
                    throw new IllegalStateException('Expected stream item, got: ' . json_encode($line));
                }
                yield $line['Item'];
            }
        } finally {
            $response->getResponse()->close();
        }
    }

    /**
     * @param resource $stream
     * @return Generator<array>
     */
    public static function readJsonLines($stream): Generator
    {
        while (($line = fgets($stream)) !== false) {
            if (trim($line) === '') {
                continue;
            }
            yield json_decode($line, true, 512, JSON_THROW_ON_ERROR);
        }
    }

    /**
     * Yields the objects of the single array held by the root object, e.g. {"Results":[{...},{...}]}.
     * Tolerates the trailing comma the server writes after the last item of a time series stream.
     *
     * @param resource $stream
     * @return Generator<array>
     */
    public static function readArrayItems($stream, int $chunkSize = 8192): Generator
    {
        $depth = 0;
        $inString = false;
        $item = null;

        while (!feof($stream)) {
            $chunk = fread($stream, $chunkSize);
            if ($chunk === false || $chunk === '') {
                continue;
            }

            $length = strlen($chunk);
            $itemStart = 0;
            $i = 0;

            while ($i < $length) {
                if ($inString) {
                    $i += strcspn($chunk, '"\\', $i);
                    if ($i >= $length) {
                        break;
                    }
                    if ($chunk[$i] === '\\') {
                        if ($i + 1 >= $length) {
                            // escape sequence split across chunks: pull one more byte so the escaped char is skipped
                            $chunk .= fread($stream, 1);
                            $length = strlen($chunk);
                        }
                        $i += 2;
                        continue;
                    }
                    $inString = false;
                    $i++;
                    continue;
                }

                $i += strcspn($chunk, '{}[]"', $i);
                if ($i >= $length) {
                    break;
                }

                $char = $chunk[$i];
                if ($char === '"') {
                    $inString = true;
                } elseif ($char === '{' || $char === '[') {
                    $depth++;
                    if ($depth === 3) {
                        $item = '';
                        $itemStart = $i;
                    }
                } else {
                    if ($depth === 3 && $item !== null) {
                        yield json_decode($item . substr($chunk, $itemStart, $i - $itemStart + 1), true, 512, JSON_THROW_ON_ERROR);
                        $item = null;
                    }
                    $depth--;
                }
                $i++;
            }

            if ($item !== null) {
                $item .= substr($chunk, $itemStart);
            }
        }
    }
}
