<?php
declare(strict_types=1);

// Name: Zechariah Samuel Egyei | Student ID: 22478942 | Question 3

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$amount = 200.0;

/** @var PaymentMethod[] $methods */
$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4242424242424242'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}

echo sprintf('Total Fees: GHS %.2f', $totalFees) . PHP_EOL;

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo 'Caught invalid mobile money number: ' . $e->getMessage() . PHP_EOL;
}