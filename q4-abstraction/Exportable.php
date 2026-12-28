<?php
declare(strict_types=1);

// Name: Zechariah Samuel Egyei | Student ID: 22478942 | Question 4

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}