<?php
declare(strict_types=1);

// Name: Zechariah Samuel Egyei | Student ID: 22478942 | Question 4

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}