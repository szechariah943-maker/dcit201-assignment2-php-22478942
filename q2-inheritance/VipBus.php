<?php

declare(strict_types=1);

require_once __DIR__ . '/IntercityBus.php';

class VipBus extends IntercityBus
{
    private bool $hasWifi;

    public function __construct(
        string $registrationNumber,
        int $capacity,
        float $baseFare,
        string $company,
        bool $hasWifi
    ) {
        parent::__construct($registrationNumber, $capacity, $baseFare, $company);
        $this->hasWifi = $hasWifi;
    }

    public function calculateFare(float $km): float
    {
        return parent::calculateFare($km) * 1.50;
    }

    public function getDetails(): string
    {
        return parent::getDetails() . ' | Wi-Fi: ' . ($this->hasWifi ? 'Yes' : 'No');
    }
}