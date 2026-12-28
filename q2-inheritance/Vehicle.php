<?php

declare(strict_types=1);

class Vehicle
{
    public const RATE_PER_KM = 1.50;

    private string $registrationNumber;
    private int $capacity;
    protected float $baseFare;

    public function __construct(string $registrationNumber, int $capacity, float $baseFare)
    {
        if ($capacity <= 0) {
            throw new InvalidArgumentException('Capacity must be greater than 0.');
        }

        $this->registrationNumber = trim($registrationNumber);
        $this->capacity = $capacity;
        $this->baseFare = $baseFare;
    }

    final public function getRegistrationNumber(): string
    {
        return $this->registrationNumber;
    }

    public function getCapacity(): int
    {
        return $this->capacity;
    }

    public function calculateFare(float $km): float
    {
        return $this->baseFare + (self::RATE_PER_KM * $km);
    }

    public function getDetails(): string
    {
        return sprintf(
            'Reg: %s | Capacity: %d',
            $this->registrationNumber,
            $this->capacity
        );
    }
}