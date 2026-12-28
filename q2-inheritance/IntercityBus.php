<?php

declare(strict_types=1);

require_once __DIR__ . '/Vehicle.php';

class IntercityBus extends Vehicle
{
    private string $company;

    public function __construct(string $registrationNumber, int $capacity, float $baseFare, string $company)
    {
        parent::__construct($registrationNumber, $capacity, $baseFare);
        $this->company = trim($company);
    }

    public function getCompany(): string
    {
        return $this->company;
    }

    public function getDetails(): string
    {
        return parent::getDetails() . ' | Company: ' . $this->company;
    }
}