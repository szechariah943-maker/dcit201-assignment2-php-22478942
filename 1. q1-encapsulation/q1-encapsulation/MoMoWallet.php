<?php

declare(strict_types=1);

class MoMoWallet
{
    public const DAILY_LIMIT = 5000.0;

    private string $ownerName;
    private string $phoneNumber;
    private string $pin;
    private float $balance = 0.0;
    private float $withdrawnToday = 0.0;
    private int $transactionCount = 0;

    public function __construct(string $ownerName, string $phoneNumber, string $pin)
    {
        if (!preg_match('/^0\d{9}$/', $phoneNumber)) {
            throw new InvalidArgumentException('Phone number must be 10 digits starting with 0.');
        }

        if (!preg_match('/^\d{4}$/', $pin)) {
            throw new InvalidArgumentException('PIN must be exactly 4 digits.');
        }

        $this->ownerName = trim($ownerName);
        $this->phoneNumber = $phoneNumber;
        $this->pin = $pin;
    }

    public function deposit(float $amount): bool
    {
        if ($amount <= 0) {
            return false;
        }

        $this->balance += $amount;
        $this->transactionCount++;
        return true;
    }

    public function withdraw(float $amount, string $pin): bool
    {
        if ($pin !== $this->pin) {
            return false;
        }

        if ($amount <= 0 || $amount > $this->balance) {
            return false;
        }

        if (($this->withdrawnToday + $amount) > self::DAILY_LIMIT) {
            return false;
        }

        $this->balance -= $amount;
        $this->withdrawnToday += $amount;
        $this->transactionCount++;
        return true;
    }

    public function transfer(?MoMoWallet $to, float $amount, string $pin): bool
    {
        if ($to === null || $to === $this) {
            return false;
        }

        if (!$this->withdraw($amount, $pin)) {
            return false;
        }

        $to->balance += $amount;
        $to->transactionCount++;
        return true;
    }

    public function changePin(string $oldPin, string $newPin): bool
    {
        if ($oldPin !== $this->pin) {
            return false;
        }

        if (!preg_match('/^\d{4}$/', $newPin)) {
            return false;
        }

        $this->pin = $newPin;
        return true;
    }

    public function getOwnerName(): string
    {
        return $this->ownerName;
    }

    public function getPhoneNumber(): string
    {
        return $this->phoneNumber;
    }

    public function getBalance(): float
    {
        return $this->balance;
    }

    public function getTransactionCount(): int
    {
        return $this->transactionCount;
    }

    public function getMaskedPhone(): string
    {
        return substr($this->phoneNumber, 0, 3) . '****' . substr($this->phoneNumber, -3);
    }

    public function __toString(): string
    {
        return sprintf(
            '%s (%s): GHS %.2f',
            $this->ownerName,
            $this->getMaskedPhone(),
            $this->balance
        );
    }
}