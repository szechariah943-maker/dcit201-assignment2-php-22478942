<?php
declare(strict_types=1);

// Name: Zechariah Samuel Egyei | Student ID: 22478942 | Question 3

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
    }

    public function getName(): string
    {
        return 'Bank Transfer (' . trim($this->bankName) . ')';
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}