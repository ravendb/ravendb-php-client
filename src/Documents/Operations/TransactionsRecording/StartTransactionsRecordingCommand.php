<?php

namespace RavenDB\Documents\Operations\TransactionsRecording;

use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\ServerNode;
use RavenDB\Http\VoidRavenCommand;

class StartTransactionsRecordingCommand extends VoidRavenCommand
{
    private string $filePath;

    public function __construct(?string $filePath)
    {
        parent::__construct();

        if (empty($filePath)) {
            throw new IllegalArgumentException("filePath cannot be null or empty");
        }

        $this->filePath = $filePath;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/admin/transactions/start-recording";
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $options = [
            'json' => ['File' => $this->filePath],
            'headers' => [
                'Content-Type' => 'application/json'
            ]
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST, $options);
    }
}
