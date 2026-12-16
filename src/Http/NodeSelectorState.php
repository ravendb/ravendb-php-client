<?php

namespace RavenDB\Http;

use RavenDB\Utils\AtomicInteger;

class NodeSelectorState
{
    public ?Topology $topology = null;
    public ServerNodeList $nodes;
    public array $failures = [];
    public array $fastestRecords = [];
    public int $fastest = 0;
    public int $speedTestMode = 0;
    public int $unlikelyEveryoneFaultedChoiceIndex = 0;

    public function __construct(?Topology $topology, ?NodeSelectorState $prevState = null)
    {
        $this->topology = $topology;
        $this->nodes = $topology->getNodes();

        for ($i = 0; $i < count($this->nodes); $i++) {
            $this->failures[$i] = new AtomicInteger(0);
            $this->fastestRecords[$i] = 0;
        }

        if ($prevState !== null) {
            $this->inheritFastest($prevState);
        }
    }

    private function inheritFastest(NodeSelectorState $prevState): void
    {
        if ($prevState->fastest < 0 || $prevState->fastest >= count($prevState->nodes)) {
            return;
        }

        $fastestTag = $prevState->nodes[$prevState->fastest]->getClusterTag();
        $index = 0;
        foreach ($this->nodes as $node) {
            if ($node->getClusterTag() == $fastestTag) {
                $this->fastest = $index;
                break;
            }
            $index++;
        }

        if ($index >= count($this->nodes)) {
            $this->speedTestMode = 2;
        } else if ($this->fastest < count($prevState->fastestRecords) && $prevState->fastestRecords[$this->fastest] < 10) {
            $this->speedTestMode = $prevState->speedTestMode;
        }
    }

    public function getNodeWhenEveryoneMarkedAsFaulted(): CurrentIndexAndNode
    {
        $index = $this->unlikelyEveryoneFaultedChoiceIndex;
        $this->unlikelyEveryoneFaultedChoiceIndex = ($this->unlikelyEveryoneFaultedChoiceIndex + 1) % $this->nodes->count();

        return new CurrentIndexAndNode($index, $this->nodes[$index]);
    }
}
