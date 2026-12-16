<?php

namespace RavenDB\ServerWide\Operations\ConnectionStrings;

use RavenDB\Documents\Operations\Etl\Olap\OlapConnectionString;
use RavenDB\Documents\Operations\Etl\Queue\QueueConnectionString;
use RavenDB\Documents\Operations\Etl\RavenConnectionString;
use RavenDB\Documents\Operations\Etl\Sql\SqlConnectionString;
use RavenDB\Exceptions\UnsupportedOperationException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\ServerWide\ConnectionStringType;

class GetServerWideConnectionStringsCommand extends RavenCommand
{
    private const CONNECTION_STRING_CLASSES = [
        'Raven' => RavenConnectionString::class,
        'Sql' => SqlConnectionString::class,
        'Olap' => OlapConnectionString::class,
        'Queue' => QueueConnectionString::class,
    ];

    private ?string $connectionStringName;
    private ConnectionStringType $type;

    public function __construct(?string $connectionStringName = null, ?ConnectionStringType $type = null)
    {
        parent::__construct(GetServerWideConnectionStringsResult::class);

        $this->connectionStringName = $connectionStringName;
        $this->type = $type ?? ConnectionStringType::none();
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        $queryParams = [];
        if ($this->connectionStringName !== null) {
            $queryParams[] = 'name=' . rawurlencode($this->connectionStringName);
        }
        if (!$this->type->isNone()) {
            $queryParams[] = 'type=' . $this->type->getValue();
        }

        $url = $serverNode->getUrl() . '/admin/configuration/server-wide/connection-strings';

        return empty($queryParams) ? $url : $url . '?' . implode('&', $queryParams);
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode), HttpRequest::GET);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            $this->throwInvalidResponse();
        }

        $results = [];
        foreach (json_decode($response, true)['Results'] ?? [] as $item) {
            $results[] = $this->toServerWideConnectionString($item);
        }

        $this->result = new GetServerWideConnectionStringsResult();
        $this->result->setResults($results);
    }

    private function toServerWideConnectionString(array $item): ServerWideConnectionString
    {
        $type = $item['Type'] ?? '';
        $class = self::CONNECTION_STRING_CLASSES[$type] ?? throw new UnsupportedOperationException("Unknown connection string type: " . $type);

        $serverWideConnectionString = new ServerWideConnectionString();
        $serverWideConnectionString->setConnectionString($this->getMapper()->denormalize($item, $class));
        $serverWideConnectionString->setExcludedDatabases($item['ExcludedDatabases'] ?? null);

        return $serverWideConnectionString;
    }
}
