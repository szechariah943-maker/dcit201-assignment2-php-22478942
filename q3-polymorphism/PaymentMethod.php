<?php
declare(strict_types=1);

// Name: Zechariah Samuel Egyei | Student ID: 22478942 | Question 3

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}