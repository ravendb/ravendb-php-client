<?php

namespace RavenDB\Documents\Commands\Batches;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Session\TransactionMode;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\Json\BatchCommandResult;
use RavenDB\Primitives\CleanCloseable;
use RavenDB\Type\Duration;
use RavenDB\Utils\TimeUtils;
use Symfony\Component\Mime\Part\Multipart\FormDataPart;
use Symfony\Component\Mime\Part\TextPart;

class SingleNodeBatchCommand extends RavenCommand implements CleanCloseable
{
    private array $attachmentStreams = [];
    private ?DocumentConventions $conventions;
    private array $commands = [];
    private ?BatchOptions $options;
    private TransactionMode $mode;

    /**
     * @throws IllegalArgumentException|IllegalStateException
     */
    public function __construct(
        ?DocumentConventions $conventions,
        ?array $commands,
        ?BatchOptions $options = null,
        ?TransactionMode $mode = null
    ) {
        parent::__construct(BatchCommandResult::class);

        $this->commands = $commands ?? [];
        $this->options = $options;
        $this->conventions = $conventions;
        $this->mode = $mode ?? TransactionMode::singleNode();

        if ($conventions == null) {
            throw new IllegalArgumentException("conventions cannot be null");
        }

        if ($commands == null) {
            throw new IllegalArgumentException("commands cannot be null");
        }

        /** @var CommandDataInterface $command */
        foreach ($commands as $command) {
            if ($command instanceof PutAttachmentCommandData) {

                /** @var PutAttachmentCommandData $putAttachmentCommandData */
                $putAttachmentCommandData = $command;

                if ($this->attachmentStreams == null) {
                    $this->attachmentStreams = [];
                }

                $stream = $putAttachmentCommandData->getStream();
                if (in_array($stream, $this->attachmentStreams)) {
                    PutAttachmentCommandHelper::throwStreamWasAlreadyUsed();
                } else {
                    $this->attachmentStreams[] = $stream;
                }
            }
        }

        $this->timeout = $options?->getRequestTimeout();
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $request = new HttpRequest($this->createUrl($serverNode), HttpRequest::POST);

        $commands = [];
        /** @var CommandDataInterface $command */
        foreach ($this->commands as $command) {
            $json = $command->serialize($this->conventions);
            if (!$serverNode->isSupportsAtomicClusterWrites()) {
                unset($json['OriginalChangeVector']);
            }
            $commands[] = $json;
        }

        $options = [
            'headers' => [
                'Accept' => 'application/json',
            ],
            'json' => [
                'Commands' => $commands
            ]
        ];

        if ($this->mode->isClusterWide()) {
            $options['json']['TransactionMode'] = 'ClusterWide';
        }

        if (!empty($this->attachmentStreams)) {
            $formFields = [
                'main' => $this->getMapper()->serialize($options['json'], 'json')
            ];
            unset($options['json']);

            $nameCounter = 1;
            foreach ($this->attachmentStreams as $stream) {
                $part = $stream instanceof TextPart ? $stream : new TextPart($stream, 'utf-8', 'plain', '8bit');
                if (!$part->getHeaders()->has('Command-Type')) {
                    $part->getHeaders()->addTextHeader('Command-Type', 'AttachmentStream');
                }
                $formFields["attachment" . $nameCounter++] = $part;
            }

            $formData = new FormDataPart($formFields);
            $options['headers'] = $formData->getPreparedHeaders()->toArray();
            $options['body'] = $formData->bodyToIterable();
        }

        $request->setOptions($options);

        return $request;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        $path = $serverNode->getUrl() . '/databases/' . $serverNode->getDatabase() . '/bulk_docs?';
        $path .= $this->appendOptions();

        return $path;
    }

    protected function appendOptions(): string
    {
        $options = "";

        if ($this->options == null) {
            return $options;
        }

        $replicationOptions = $this->options->getReplicationOptions();
        if ($replicationOptions != null) {
            $options .= '&waitForReplicasTimeout=';
            $options .= TimeUtils::durationToTimeSpan($replicationOptions->getWaitForReplicasTimeout());

            $options .= '&throwOnTimeoutInWaitForReplicas=';
            $options .= $replicationOptions->isThrowOnTimeoutInWaitForReplicas() ? 'true' : 'false';

            $options .= '&numberOfReplicasToWaitFor=';
            $options .= $replicationOptions->isMajority() ? "majority" : $replicationOptions->getNumberOfReplicasToWaitFor();
        }

        $indexOptions = $this->options->getIndexOptions();
        if ($indexOptions != null) {
            if ($indexOptions->getWaitForIndexesTimeout() != null) {
                $options .= '&waitForIndexesTimeout=';
                $options .= TimeUtils::durationToTimeSpan($indexOptions->getWaitForIndexesTimeout());
            }

            $options .= '&waitForIndexThrow=';
            $options .= $indexOptions->isThrowOnTimeoutInWaitForIndexes() ? 'true' : 'false';

            foreach ($indexOptions->getWaitForSpecificIndexes() as $specificIndex) {
                if ($specificIndex != null) {
                    $options .= '&waitForSpecificIndex=' . urlEncode($specificIndex);
                }
            }
        }

        $shardedBatchBehavior = $this->options->getShardedOptions()?->getBatchBehavior();
        if ($shardedBatchBehavior !== null && !$shardedBatchBehavior->isDefault()) {
            $options .= '&shardedBatchBehavior=' . $shardedBatchBehavior;
        }

        return $options;
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if (empty($response)) {
            throw new IllegalStateException('Got null response from the server after doing a batch, something is very wrong. Probably a garbled response.');
        }

        $resultObject = $this->getMapper()->deserialize($response, $this->getResultClass(), 'json');

        $this->setResult($resultObject);
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function close(): void
    {
        // empty
    }

    public function getResult(): ?BatchCommandResult
    {
        /** @var BatchCommandResult $result */
        $result = parent::getResult();

        return $result;
    }
}
