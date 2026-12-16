<?php

namespace RavenDB\Documents\Subscriptions;

use Closure;
use RavenDB\Documents\DataArchival\ArchivedDataProcessingBehavior;

class SubscriptionCreationOptions
{
    private ?string $name = null;
    private ?string $query = null;
    private ?string $changeVector = null;
    private ?string $mentorNode = null;
    private bool $disabled = false;
    private bool $pinToMentorNode = false;
    private ?ArchivedDataProcessingBehavior $archivedDataProcessingBehavior = null;
    private ?Closure $includes = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getQuery(): ?string
    {
        return $this->query;
    }

    public function setQuery(?string $query): void
    {
        $this->query = $query;
    }

    public function getChangeVector(): ?string
    {
        return $this->changeVector;
    }

    public function setChangeVector(?string $changeVector): void
    {
        $this->changeVector = $changeVector;
    }

    public function getMentorNode(): ?string
    {
        return $this->mentorNode;
    }

    public function setMentorNode(?string $mentorNode): void
    {
        $this->mentorNode = $mentorNode;
    }

    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    public function setDisabled(bool $disabled): void
    {
        $this->disabled = $disabled;
    }

    public function isPinToMentorNode(): bool
    {
        return $this->pinToMentorNode;
    }

    public function setPinToMentorNode(bool $pinToMentorNode): void
    {
        $this->pinToMentorNode = $pinToMentorNode;
    }

    public function getArchivedDataProcessingBehavior(): ?ArchivedDataProcessingBehavior
    {
        return $this->archivedDataProcessingBehavior;
    }

    public function setArchivedDataProcessingBehavior(?ArchivedDataProcessingBehavior $archivedDataProcessingBehavior): void
    {
        $this->archivedDataProcessingBehavior = $archivedDataProcessingBehavior;
    }

    public function getIncludes(): ?Closure
    {
        return $this->includes;
    }

    /**
     * @param Closure(SubscriptionIncludeBuilder): void|null $includes
     */
    public function setIncludes(?Closure $includes): void
    {
        $this->includes = $includes;
    }

    public function toRequestBody(): array
    {
        return [
            'Name' => $this->name,
            'Query' => $this->query,
            'ChangeVector' => $this->changeVector,
            'MentorNode' => $this->mentorNode,
            'Disabled' => $this->disabled,
            'PinToMentorNode' => $this->pinToMentorNode,
            'ArchivedDataProcessingBehavior' => $this->archivedDataProcessingBehavior?->getValue(),
        ];
    }
}
