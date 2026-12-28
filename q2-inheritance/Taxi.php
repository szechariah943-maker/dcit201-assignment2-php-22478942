<?php

declare(strict_types=1);

require_once __DIR__ . '/Vehicle.php';

class Taxi extends Vehicle
{
    private bool $airConditioned;

    public function __construct(string $registrationNumber, float $baseFare, bool $airConditioned)
    {
        parent::__construct($registrationNumber, 4, $baseFare);
        $this->airConditioned = $airConditioned;
    }

    public function calculateFare(float $km): float
    {
        $fare = parent::calculateFare($km);
        return $this->airConditioned ? $fare * 1.20 : $fare;
    }

    public function getDetails(): string
    {
        return parent::getDetails() . ' | A/C: ' . ($this->airConditioned ? 'Yes' : 'No');
    }
}