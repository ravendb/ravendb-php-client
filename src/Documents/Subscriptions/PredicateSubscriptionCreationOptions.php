<?php

namespace RavenDB\Documents\Subscriptions;

use RavenDB\Documents\DataArchival\ArchivedDataProcessingBehavior;

class PredicateSubscriptionCreationOptions
{
    private ?string $name = null;
    private ?string $changeVector = null;
    private ?string $mentorNode = null;
    private bool $disabled = false;
    private bool $pinToMentorNode = false;
    private ?ArchivedDataProcessingBehavior $archivedDataProcessingBehavior = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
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

    public function toSubscriptionCreationOptions(): SubscriptionCreationOptions
    {
        $options = new SubscriptionCreationOptions();
        $options->setName($this->name);
        $options->setChangeVector($this->changeVector);
        $options->setMentorNode($this->mentorNode);
        $options->setPinToMentorNode($this->pinToMentorNode);
        $options->setDisabled($this->disabled);
        $options->setArchivedDataProcessingBehavior($this->archivedDataProcessingBehavior);
        return $options;
    }
}
