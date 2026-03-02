<?php

namespace App\Domain\Entities;

use DateTime;
use App\Domain\Entities\Enums\SparkStatus;
use App\Domain\Entities\Enums\SparkType;

class Spark {
    private string $id;
    private string $content;
    private SparkType $type;
    private SparkStatus $status;
    private int $xp_earned = 0;
    private DateTime $last_interacted_at;

    public function __construct(string $id, string $content, SparkType $type, SparkStatus $status, DateTime $last_interacted_at)
    {
        $this->id = $id;
        $this->content = $content;
        $this->type = $type;
        $this->status = $status;
        $this->last_interacted_at = $last_interacted_at;
    }

    // Define valid status transitions
    private const VALID_TRANSITIONS = [
        SparkStatus::INBOX->value => [SparkStatus::ACTIVE],
        SparkStatus::ACTIVE->value => [SparkStatus::MASTERED],
        SparkStatus::MASTERED->value => [],
        SparkStatus::GRAVEYARD->value => [],
    ];

    public function transitionStatus(SparkStatus $newStatus): void 
    {
        $allowed = self::VALID_TRANSITIONS[$this->status->value];
        if (!in_array($newStatus, $allowed)) {
            throw new \Exception("Cannot transition from {$this->status->value} to {$newStatus->value}");
        }

        $amount = self::TRANSITION_XP[$newStatus->value];

        $this->awardXp($amount);
        $this->status = $newStatus;
    }

    // Define XP rewards for mastering a spark based on type
    private const TRANSITION_XP = [
        SparkStatus::INBOX->value => 10,
        SparkStatus::ACTIVE->value => 20,
        SparkStatus::MASTERED->value => 50,
        SparkStatus::GRAVEYARD->value => 0,
    ];

    public function awardXp(int $amount): void
    {
        $this->xp_earned += $amount;
    }

    // Getters for properties
    public function getId(): string
    {
        return $this->id;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getType(): SparkType
    {
        return $this->type;
    }

    public function getStatus(): SparkStatus
    {
        return $this->status;
    }

    public function getXpEarned(): int
    {
        return $this->xp_earned;
    }

    public function getLastInteractedAt(): DateTime
    {
        return $this->last_interacted_at;
    }

}