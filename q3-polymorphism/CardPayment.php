<?php
declare(strict_types=1);

// Name: Zechariah Samuel Egyei | Student ID: 22478942 | Question 3

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $last4;

    public function __construct(string $cardNumber)
    {
        $digits = preg_replace('/\D/', '', $cardNumber) ?? '';
        if (strlen($digits) < 4) {
            throw new InvalidArgumentException('Card number must have at least 4 digits.');
        }

        $this->last4 = substr($digits, -4);
    }

    public function getName(): string
    {
        return 'Card ending in ' . $this->last4;
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}