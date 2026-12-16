<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\ServerWide\ConflictSolver;
use RavenDB\Utils\RaftIdGenerator;

class ModifyConflictSolverCommand extends RavenCommand implements RaftCommandInterface
{
    private string $databaseName;
    private ModifyConflictSolverOperation $solver;

    public function __construct(?DocumentConventions $conventions, ?string $databaseName, ModifyConflictSolverOperation $solver)
    {
        parent::__construct(ModifySolverResult::class);

        if ($conventions == null) {
            throw new IllegalArgumentException("Conventions cannot be null");
        }
        if ($databaseName == null) {
            throw new IllegalArgumentException("Database cannot be null");
        }

        $this->databaseName = $databaseName;
        $this->solver = $solver;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/admin/replication/conflicts/solver?name=" . urlencode($this->databaseName);
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $conflictSolver = new ConflictSolver();
        $conflictSolver->setResolveByCollection($this->solver->getCollectionByScript());
        $conflictSolver->setResolveToLatest($this->solver->isResolveToLatest());

        $options = [
            'json' => $this->getMapper()->normalize($conflictSolver, 'json'),
            'headers' => [
                'Content-Type' => 'application/json'
            ]
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST, $options);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            $this->throwInvalidResponse();
        }

        $this->result = $this->getMapper()->deserialize($response, $this->resultClass, 'json');
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function getRaftUniqueRequestId(): string
    {
        return RaftIdGenerator::newId();
    }
}
