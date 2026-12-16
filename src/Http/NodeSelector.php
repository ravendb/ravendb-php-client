<?php

namespace RavenDB\Http;

use Closure;
use RavenDB\Exceptions\AllTopologyNodesDownException;
use RavenDB\Exceptions\Database\DatabaseDoesNotExistException;
use RavenDB\Exceptions\RequestedNodeUnavailableException;
use RavenDB\Primitives\CleanCloseable;
use RavenDB\Primitives\Timer;
use RavenDB\Utils\AtomicInteger;

class NodeSelector implements CleanCloseable
{
    private const SPEED_TEST_PERIOD_IN_MS = 60_000;

    private ?Timer $updateFastestNodeTimer = null;
    private NodeSelectorState $state;
    private Closure $clock;

    public function getTopology(): ?Topology
    {
        return $this->state->topology;
    }

    public function __construct(?Topology $topology, ?Closure $clock = null)
    {
        $this->state = new NodeSelectorState($topology);
        $this->clock = $clock ?? Timer::monotonicClock();
    }

    public function onFailedRequest(int $nodeIndex): void
    {
        if (($nodeIndex < 0) || $nodeIndex >= count($this->state->failures)) {
            return; // probably already changed
        }

        $this->state->failures[$nodeIndex]->incrementAndGet();
    }

    public function restoreNodeIndex(ServerNode $node): void
    {
        $nodeIndex = array_search($node, $this->state->nodes->getArrayCopy(), true);
        if ($nodeIndex === false) {
            return;
        }

        $this->state->failures[$nodeIndex] = new AtomicInteger(0);
    }

    public function onUpdateTopology(?Topology $topology, bool $forceUpdate = false): bool
    {
        if ($topology == null) {
            return false;
        }

        $stateEtag = $this->state->topology->getETag() ?? 0;
        $topologyEtag = $topology->getETag() ?? 0;

        if (($stateEtag >= $topologyEtag) && !$forceUpdate) {
            return false;
        }

        $this->state = new NodeSelectorState($topology, $this->state);
        return true;
    }

    /**
     * @throws DatabaseDoesNotExistException
     * @throws RequestedNodeUnavailableException
     */
    public function getRequestedNode(string $nodeTag): CurrentIndexAndNode
    {
        $state = $this->state;
        $serverNodes = $state->nodes;
        $len = count($serverNodes);
        for ($i = 0; $i < $len; $i++) {
            if (strcmp($serverNodes[$i]->getClusterTag(), $nodeTag) == 0) {
                    return new CurrentIndexAndNode($i, $serverNodes[$i]);
            }
        }

        if (count($state->nodes) == 0) {
            throw new DatabaseDoesNotExistException("There are no nodes in the topology at all");
        }
        throw new RequestedNodeUnavailableException("Could not find requested node " . $nodeTag);
    }

    public function nodeIsAvailable(int $index): bool
    {
        return $this->state->failures[$index]->get() == 0;
    }

    /**
     * @throws DatabaseDoesNotExistException
     */
    public function getPreferredNode(): CurrentIndexAndNode
    {
        $state = $this->state;
        return self::getPreferredNodeInternal($state);
    }

    /**
     * @throws DatabaseDoesNotExistException
     */
    public static function getPreferredNodeInternal(NodeSelectorState $state): CurrentIndexAndNode
    {
        $stateFailures = $state->failures;
        $serverNodes = $state->nodes;
        $len = min(count($serverNodes), count($stateFailures));
        for ($i = 0; $i < $len; $i++) {
            if ($stateFailures[$i]->get() == 0) {
                return new CurrentIndexAndNode($i, $serverNodes[$i]);
            }
        }

        return self::unlikelyEveryoneFaultedChoice($state);
    }

    /**
     * @throws DatabaseDoesNotExistException
     */
    public function getPreferredNodeWithTopology(): CurrentIndexAndNodeAndEtag
    {
        $state = $this->state;
        $preferredNode = $this->getPreferredNodeInternal($state);
        $etag = $state->topology != null ? ($state->topology->getEtag() ?? -2) : -2;
        return new CurrentIndexAndNodeAndEtag($preferredNode->currentIndex, $preferredNode->currentNode, $etag);
    }

    private static function unlikelyEveryoneFaultedChoice(NodeSelectorState $state): CurrentIndexAndNode
    {
        // if there are all marked as failed, we'll choose the next (the one in CurrentNodeIndex)
        // one so the user will get an error (or recover :-) );
        if (count($state->nodes) == 0) {
            throw new DatabaseDoesNotExistException("There are no nodes in the topology at all");
        }

        return $state->getNodeWhenEveryoneMarkedAsFaulted();
    }

    public function getNodeBySessionId(int $sessionId): CurrentIndexAndNode
    {
        $state = $this->state;
        $count = count($state->nodes);

        if ($count == 0) {
            throw new AllTopologyNodesDownException("There are no nodes in the topology at all");
        }

        $index = abs($sessionId % $count);

        foreach ([range($index, $count - 1), $index > 0 ? range(0, $index - 1) : []] as $indexes) {
            foreach ($indexes as $i) {
                if ($this->isAvailableMember($state, $i)) {
                    return new CurrentIndexAndNode($i, $state->nodes[$i]);
                }
            }
        }

        return $this->getPreferredNode();
    }

    public function getFastestNode(): CurrentIndexAndNode
    {
        $state = $this->state;
        if ($this->isAvailableMember($state, $state->fastest)) {
            return new CurrentIndexAndNode($state->fastest, $state->nodes[$state->fastest]);
        }

        // until new fastest node is selected, we'll just use the server preferred node or failover as usual
        $this->scheduleSpeedTest();
        return $this->getPreferredNode();
    }

    private function isAvailableMember(NodeSelectorState $state, int $index): bool
    {
        return $index < count($state->failures)
            && $state->failures[$index]->get() == 0
            && $state->nodes[$index]->getServerRole()->isMember();
    }

    private function switchToSpeedTestPhase(): void
    {
        $state = $this->state;
        if ($state->speedTestMode != 0) {
            return;
        }

        $state->speedTestMode = 1;
        $state->fastestRecords = array_fill(0, count($state->failures), 0);
        $state->speedTestMode++;
    }

    public function inSpeedTestPhase(): bool
    {
        return $this->state->speedTestMode > 1;
    }

    public function recordFastest(int $index, ServerNode $node): void
    {
        $state = $this->state;

        if ($index < 0 || $index >= count($state->fastestRecords)) {
            return;
        }

        if ($node !== $state->nodes[$index]) {
            return;
        }

        if (++$state->fastestRecords[$index] >= 10) {
            $this->selectFastest($state, $index);
            return;
        }

        if (++$state->speedTestMode <= count($state->nodes) * 10) {
            return;
        }

        $this->selectFastest($state, self::findMaxIndex($state));
    }

    private static function findMaxIndex(NodeSelectorState $state): int
    {
        $maxIndex = 0;
        $maxValue = 0;

        foreach ($state->fastestRecords as $i => $value) {
            if ($maxValue >= $value) {
                continue;
            }

            $maxIndex = $i;
            $maxValue = $value;
        }

        return $maxIndex;
    }

    private function selectFastest(NodeSelectorState $state, int $index): void
    {
        $state->fastest = $index;
        $state->speedTestMode = 0;
        $this->scheduleSpeedTest();
    }

    public function scheduleSpeedTest(): void
    {
        if ($this->updateFastestNodeTimer !== null) {
            return;
        }

        $this->switchToSpeedTestPhase();
        $this->updateFastestNodeTimer = new Timer(
            fn() => $this->switchToSpeedTestPhase(),
            self::SPEED_TEST_PERIOD_IN_MS,
            self::SPEED_TEST_PERIOD_IN_MS,
            $this->clock
        );
    }

    public function runDueTimers(): void
    {
        $this->updateFastestNodeTimer?->runIfDue();
    }

    public function close(): void
    {
        $this->updateFastestNodeTimer?->close();
    }
}
