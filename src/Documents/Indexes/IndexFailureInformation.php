<?php

namespace RavenDB\Documents\Indexes;

use Symfony\Component\Serializer\Attribute\SerializedName;

class IndexFailureInformation
{
    private const FAILURE_THRESHOLD = 0.15;
    private const SUFFICIENT_NUMBER_OF_ATTEMPTS_TO_CHECK_FAILURE_RATE = 100;
    private const MINIMAL_NUMBER_OF_ATTEMPTS_TO_CHECK_FAILURE_RATE = 6;

    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("MapAttempts")]
    private int $mapAttempts = 0;

    #[SerializedName("MapSuccesses")]
    private int $mapSuccesses = 0;

    #[SerializedName("MapErrors")]
    private int $mapErrors = 0;

    #[SerializedName("MapReferenceAttempts")]
    private ?int $mapReferenceAttempts = null;

    #[SerializedName("MapReferenceSuccesses")]
    private ?int $mapReferenceSuccesses = null;

    #[SerializedName("MapReferenceErrors")]
    private ?int $mapReferenceErrors = null;

    #[SerializedName("ReduceAttempts")]
    private ?int $reduceAttempts = null;

    #[SerializedName("ReduceSuccesses")]
    private ?int $reduceSuccesses = null;

    #[SerializedName("ReduceErrors")]
    private ?int $reduceErrors = null;

    public function isInvalidIndex(bool $isStale): bool
    {
        return self::checkIndexInvalid(
            $this->mapAttempts,
            $this->mapErrors,
            $this->mapReferenceAttempts,
            $this->mapReferenceErrors,
            $this->reduceAttempts,
            $this->reduceErrors,
            $isStale
        );
    }

    public static function checkIndexInvalid(
        int $mapAttempts,
        int $mapErrors,
        ?int $mapReferenceAttempts,
        ?int $mapReferenceErrors,
        ?int $reduceAttempts,
        ?int $reduceErrors,
        bool $isStale
    ): bool {
        $attempts = $mapAttempts + ($mapReferenceAttempts ?? 0) + ($reduceAttempts ?? 0);
        $errors = $mapErrors + ($mapReferenceErrors ?? 0) + ($reduceErrors ?? 0);

        if ($attempts == 0 || $errors == 0) {
            return false;
        }

        if ($attempts > self::SUFFICIENT_NUMBER_OF_ATTEMPTS_TO_CHECK_FAILURE_RATE) {
            return ($errors / $attempts) > self::FAILURE_THRESHOLD;
        }

        if ($isStale) {
            return false;
        }

        if ($attempts >= self::MINIMAL_NUMBER_OF_ATTEMPTS_TO_CHECK_FAILURE_RATE) {
            return ($errors / $attempts) > self::FAILURE_THRESHOLD;
        }

        return $attempts == $errors;
    }

    public function getFailureRate(): float
    {
        $attempts = $this->mapAttempts + ($this->mapReferenceAttempts ?? 0) + ($this->reduceAttempts ?? 0);
        if ($attempts == 0) {
            return 0;
        }

        $errors = $this->mapErrors + ($this->mapReferenceErrors ?? 0) + ($this->reduceErrors ?? 0);

        return $errors / $attempts;
    }

    public function getErrorMessage(): string
    {
        $rate = round($this->getFailureRate() * 100, 2) . '%';

        if ($this->reduceAttempts === null) {
            return "Index " . $this->name . " is invalid, out of " . $this->mapAttempts . " map attempts, " . $this->mapErrors
                . " has failed. Error rate of " . $rate . " exceeds allowed 15% error rate";
        }

        return "Index " . $this->name . " is invalid, out of " . $this->mapAttempts . " map attempts and " . $this->reduceAttempts
            . " reduce attempts, " . $this->mapErrors . " and " . $this->reduceErrors
            . " has failed respectively. Error rate of " . $rate . " exceeds allowed 15% error rate";
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getMapAttempts(): int
    {
        return $this->mapAttempts;
    }

    public function setMapAttempts(int $mapAttempts): void
    {
        $this->mapAttempts = $mapAttempts;
    }

    public function getMapSuccesses(): int
    {
        return $this->mapSuccesses;
    }

    public function setMapSuccesses(int $mapSuccesses): void
    {
        $this->mapSuccesses = $mapSuccesses;
    }

    public function getMapErrors(): int
    {
        return $this->mapErrors;
    }

    public function setMapErrors(int $mapErrors): void
    {
        $this->mapErrors = $mapErrors;
    }

    public function getMapReferenceAttempts(): ?int
    {
        return $this->mapReferenceAttempts;
    }

    public function setMapReferenceAttempts(?int $mapReferenceAttempts): void
    {
        $this->mapReferenceAttempts = $mapReferenceAttempts;
    }

    public function getMapReferenceSuccesses(): ?int
    {
        return $this->mapReferenceSuccesses;
    }

    public function setMapReferenceSuccesses(?int $mapReferenceSuccesses): void
    {
        $this->mapReferenceSuccesses = $mapReferenceSuccesses;
    }

    public function getMapReferenceErrors(): ?int
    {
        return $this->mapReferenceErrors;
    }

    public function setMapReferenceErrors(?int $mapReferenceErrors): void
    {
        $this->mapReferenceErrors = $mapReferenceErrors;
    }

    public function getReduceAttempts(): ?int
    {
        return $this->reduceAttempts;
    }

    public function setReduceAttempts(?int $reduceAttempts): void
    {
        $this->reduceAttempts = $reduceAttempts;
    }

    public function getReduceSuccesses(): ?int
    {
        return $this->reduceSuccesses;
    }

    public function setReduceSuccesses(?int $reduceSuccesses): void
    {
        $this->reduceSuccesses = $reduceSuccesses;
    }

    public function getReduceErrors(): ?int
    {
        return $this->reduceErrors;
    }

    public function setReduceErrors(?int $reduceErrors): void
    {
        $this->reduceErrors = $reduceErrors;
    }
}
