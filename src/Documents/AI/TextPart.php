<?php

namespace RavenDB\Documents\AI;

class TextPart extends ContentPart
{
    private ?string $text;

    public function __construct(?string $text)
    {
        parent::__construct("text");

        $this->text = $text;
    }

    public function getText(): ?string
    {
        return $this->text;
    }

    public function setText(?string $text): void
    {
        $this->text = $text;
    }

    public function toJson(): array
    {
        return [
            "type" => $this->getType(),
            "text" => $this->text,
        ];
    }
}
