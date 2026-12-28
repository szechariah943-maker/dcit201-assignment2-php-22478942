<?php
declare(strict_types=1);

// Name: Zechariah Samuel Egyei | Student ID: 22478942 | Question 3

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    private string $phone;

    public function __construct(
        private Network $network,
        string $phone
    ) {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException('Mobile money number must be 10 digits starting with 0.');
        }

        $this->phone = $phone;
    }

    public function getName(): string
    {
        return sprintf('Mobile Money (%s - %s)', $this->network->value, $this->phone);
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.01, 2);
    }
}