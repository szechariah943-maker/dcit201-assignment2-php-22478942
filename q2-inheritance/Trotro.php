<?php

declare(strict_types=1);

require_once __DIR__ . '/Vehicle.php';

class Trotro extends Vehicle
{
    private string $route;

    public function __construct(string $registrationNumber, int $capacity, float $baseFare, string $route)
    {
        parent::__construct($registrationNumber, $capacity, $baseFare);
        $this->route = trim($route);
    }

    public function calculateFare(float $km): float
    {
        return $this->baseFare + (0.80 * $km);
    }

    public function getDetails(): string
    {
        return parent::getDetails() . ' | Route: ' . $this->route;
    }
}