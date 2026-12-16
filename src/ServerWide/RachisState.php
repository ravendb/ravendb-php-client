<?php

namespace RavenDB\ServerWide;

use RavenDB\Type\ValueObjectInterface;

class RachisState implements ValueObjectInterface
{
    public const PASSIVE = 'Passive';
    public const CANDIDATE = 'Candidate';
    public const FOLLOWER = 'Follower';
    public const LEADER_ELECT = 'LeaderElect';
    public const LEADER = 'Leader';

    private string $value;

    public function __construct(string $value)
    {
        $this->value = $value;
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function isPassive(): bool
    {
        return $this->value == self::PASSIVE;
    }

    public static function passive(): self
    {
        return new self(self::PASSIVE);
    }

    public function isCandidate(): bool
    {
        return $this->value == self::CANDIDATE;
    }

    public static function candidate(): self
    {
        return new self(self::CANDIDATE);
    }

    public function isFollower(): bool
    {
        return $this->value == self::FOLLOWER;
    }

    public static function follower(): self
    {
        return new self(self::FOLLOWER);
    }

    public function isLeaderElect(): bool
    {
        return $this->value == self::LEADER_ELECT;
    }

    public static function leaderElect(): self
    {
        return new self(self::LEADER_ELECT);
    }

    public function isLeader(): bool
    {
        return $this->value == self::LEADER;
    }

    public static function leader(): self
    {
        return new self(self::LEADER);
    }
}
