<?php

declare(strict_types=1);

require_once __DIR__ . '/MoMoWallet.php';

$wallet1 = new MoMoWallet('Kelly Mensah', '0241234567', '1234');
$wallet2 = new MoMoWallet('Joshua Addo', '0209876543', '4321');

echo 'Valid deposit (6000.00): ' . ($wallet1->deposit(6000.00) ? 'true' : 'false') . PHP_EOL;
echo 'Invalid deposit (-50.00): ' . ($wallet1->deposit(-50.00) ? 'true' : 'false') . PHP_EOL;
echo 'Invalid deposit (0.00): ' . ($wallet1->deposit(0.00) ? 'true' : 'false') . PHP_EOL;
echo 'Withdraw with wrong PIN: ' . ($wallet1->withdraw(500.00, '0000') ? 'true' : 'false') . PHP_EOL;
echo 'Valid withdraw (1500.00): ' . ($wallet1->withdraw(1500.00, '1234') ? 'true' : 'false') . PHP_EOL;
echo 'Transfer 1000.00 to wallet2: ' . ($wallet1->transfer($wallet2, 1000.00, '1234') ? 'true' : 'false') . PHP_EOL;
echo 'Withdraw larger than balance (9000.00): ' . ($wallet1->withdraw(9000.00, '1234') ? 'true' : 'false') . PHP_EOL;
echo 'Withdraw breaking daily limit (3000.00): ' . ($wallet1->withdraw(3000.00, '1234') ? 'true' : 'false') . PHP_EOL;
echo 'Change PIN (wrong old PIN): ' . ($wallet1->changePin('9999', '2222') ? 'true' : 'false') . PHP_EOL;
echo 'Change PIN (invalid new PIN): ' . ($wallet1->changePin('1234', '12a') ? 'true' : 'false') . PHP_EOL;
echo 'Change PIN (valid): ' . ($wallet1->changePin('1234', '2222') ? 'true' : 'false') . PHP_EOL;

try {
    new MoMoWallet('Bad Phone', '12345', '1234');
} catch (InvalidArgumentException $e) {
    echo 'Caught invalid phone number: ' . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . '--- Final Wallets ---' . PHP_EOL;
echo $wallet1 . PHP_EOL;
echo $wallet2 . PHP_EOL;