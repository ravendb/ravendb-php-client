<?php

namespace RavenDB\ServerWide;

use RavenDB\Http\ServerNode;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\HttpRequestInterface;

class GetDatabaseRecordCommand extends RavenCommand
{
    private ?string $database = null;

    public function __construct(?string $database)
    {
        parent::__construct(DatabaseRecordWithEtag::class);

        $this->database = $database;
    }


    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/admin/databases?name=" . $this->database;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode), HttpRequest::GET);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            $this->result = null;
            return;
        }

        $record = $this->getMapper()->deserialize($response, $this->getResultClass(), 'json');

        foreach (get_object_vars(json_decode($response)) as $name => $value) {
            $value = self::keepEmptyObjects($value);
            if (is_array($value) && $value && method_exists($record, 'get' . $name) && is_array($record->{'get' . $name}())) {
                $record->{'set' . $name}($value);
            }
        }

        $this->result = $record;
    }

    private static function keepEmptyObjects(mixed $value): mixed
    {
        if ($value instanceof \stdClass) {
            $properties = get_object_vars($value);
            return $properties ? array_map(self::keepEmptyObjects(...), $properties) : $value;
        }

        return is_array($value) ? array_map(self::keepEmptyObjects(...), $value) : $value;
    }
}
