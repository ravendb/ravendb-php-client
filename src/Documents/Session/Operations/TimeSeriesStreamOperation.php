<?php

namespace RavenDB\Documents\Session\Operations;

use DateTimeInterface;
use Generator;
use RavenDB\Documents\Commands\StreamCommand;
use RavenDB\Documents\Session\InMemoryDocumentSessionOperations;
use RavenDB\Documents\Session\TimeSeries\TimeSeriesEntry;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Primitives\NetISO8601Utils;
use RavenDB\Type\Duration;

class TimeSeriesStreamOperation extends StreamOperation
{
    private string $docId;
    private string $name;
    private ?DateTimeInterface $from;
    private ?DateTimeInterface $to;
    private ?Duration $offset;

    public function __construct(
        InMemoryDocumentSessionOperations $session,
        ?string $docId,
        ?string $name,
        ?DateTimeInterface $from = null,
        ?DateTimeInterface $to = null,
        ?Duration $offset = null
    ) {
        parent::__construct($session);

        if (empty($docId)) {
            throw new IllegalArgumentException('DocId cannot be null or empty');
        }
        if (empty($name)) {
            throw new IllegalArgumentException('Name cannot be null or empty');
        }

        $this->docId = $docId;
        $this->name = $name;
        $this->from = $from;
        $this->to = $to;
        $this->offset = $offset;
    }

    public function createTimeSeriesRequest(): StreamCommand
    {
        $parameters = [
            'docId' => $this->docId,
            'name' => $this->name,
        ];
        if ($this->from !== null) {
            $parameters['from'] = NetISO8601Utils::format($this->from, true);
        }
        if ($this->to !== null) {
            $parameters['to'] = NetISO8601Utils::format($this->to, true);
        }
        if ($this->offset !== null) {
            $parameters['offset'] = $this->offset->format();
        }

        return new StreamCommand('streams/timeseries?' . http_build_query($parameters, '', '&', PHP_QUERY_RFC3986));
    }

    /**
     * Sends the request before returning.
     *
     * @return Generator<TimeSeriesEntry>
     */
    public function stream(): Generator
    {
        $command = $this->createTimeSeriesRequest();
        $this->session->getRequestExecutor()->execute($command, $this->session->getSessionInfo());
        $items = $this->setResult($command->getResult());

        return (function () use ($items) {
            foreach ($items as $item) {
                yield new TimeSeriesEntry($item);
            }
        })();
    }

    protected function readItems($stream): Generator
    {
        return self::readArrayItems($stream);
    }
}
