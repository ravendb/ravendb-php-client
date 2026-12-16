<?php

namespace RavenDB\Documents\Operations;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Queries\IndexQuery;
use RavenDB\Documents\Queries\QueryOperationOptions;
use RavenDB\Extensions\JsonExtensions;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\Utils\TimeUtils;

class PatchByQueryCommand extends RavenCommand
{
    private ?DocumentConventions $conventions = null;
    private ?IndexQuery $queryToUpdate = null;
    private ?QueryOperationOptions $options = null;

    public function __construct(?DocumentConventions $conventions, ?IndexQuery $queryToUpdate, ?QueryOperationOptions $options)
    {
            parent::__construct(OperationIdResult::class);
            $this->conventions = $conventions;
            $this->queryToUpdate = $queryToUpdate;
            $this->options = $options ?? new QueryOperationOptions();
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        $path = $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/queries?allowStale="
                    . ($this->options->isAllowStale() ? 'true' : 'false');
            if ($this->options->getMaxOpsPerSecond() != null) {
                $path .= "&maxOpsPerSec=" . $this->options->getMaxOpsPerSecond();
            }

            $path .= "&details=" . ($this->options->isRetrieveDetails() ? 'true' : 'false');

            if ($this->options->isIgnoreMaxStepsForScript()) {
                $path .= "&ignoreMaxStepsForScript=true";
            }

            if ($this->options->getStaleTimeout() != null) {
                $path .= "&staleTimeout=" . TimeUtils::durationToTimeSpan($this->options->getStaleTimeout());
            }

            return $path . self::indexPatchOptionsToQueryString($this->options);
    }

    public static function indexPatchOptionsToQueryString(QueryOperationOptions $options): string
    {
        $indexPatchOptions = $options->getIndexPatchOptions();
        if ($indexPatchOptions == null) {
            return '';
        }

        $result = '&waitForIndexesTimeout=' . TimeUtils::durationToTimeSpan($indexPatchOptions->getWaitForIndexesTimeout())
            . '&throwOnTimeoutInWaitForIndexes=' . ($indexPatchOptions->isThrowOnTimeoutInWaitForIndexes() ? 'true' : 'false');

        foreach ($indexPatchOptions->getWaitForSpecificIndexes() ?? [] as $specificIndex) {
            $result .= '&waitForSpecificIndexes=' . rawurlencode($specificIndex);
        }

        return $result;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $options = [
            'json'    => [
                'Query'          =>
                    JsonExtensions::writeIndexQuery($this->conventions, $this->queryToUpdate)
            ],
            'headers' => [
                'Content-Type' => 'application/json',
            ],
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::PATCH, $options);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            $this->throwInvalidResponse();
        }

        $this->result = $this->getMapper()->deserialize($response, OperationIdResult::class, 'json');
    }


}
