<?php

namespace RavenDB\Documents\Subscriptions;

class SubscriptionUpdateOptions extends SubscriptionCreationOptions
{
    private ?int $id = null;
    private bool $createNew = false;
    private bool $pinToMentorNodeWasSet = false;
    private bool $disabledWasSet = false;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function isCreateNew(): bool
    {
        return $this->createNew;
    }

    public function setCreateNew(bool $createNew): void
    {
        $this->createNew = $createNew;
    }

    public function setPinToMentorNode(bool $pinToMentorNode): void
    {
        parent::setPinToMentorNode($pinToMentorNode);
        $this->pinToMentorNodeWasSet = true;
    }

    public function setDisabled(bool $disabled): void
    {
        parent::setDisabled($disabled);
        $this->disabledWasSet = true;
    }

    public function toRequestBody(): array
    {
        $body = [];
        if ($this->id !== null) {
            $body['Id'] = $this->id;
        }
        if ($this->pinToMentorNodeWasSet) {
            $body['PinToMentorNode'] = $this->isPinToMentorNode();
        }
        $body['CreateNew'] = $this->createNew;
        $body['Name'] = $this->getName();
        $body['Query'] = $this->getQuery();
        $body['ChangeVector'] = $this->getChangeVector();
        $body['MentorNode'] = $this->getMentorNode();
        if ($this->disabledWasSet) {
            $body['Disabled'] = $this->isDisabled();
        }
        return $body;
    }
}
