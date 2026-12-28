<?php

declare(strict_types=1);

require_once __DIR__ . '/Trotro.php';
require_once __DIR__ . '/Taxi.php';
require_once __DIR__ . '/IntercityBus.php';
require_once __DIR__ . '/VipBus.php';

/** @var Vehicle[] $fleet */
$fleet = [
    new Trotro('GR-1234-24', 15, 3.00, 'Accra - Madina'),
    new Taxi('GW-4521-23', 5.00, true),
    new IntercityBus('GR-8820-25', 45, 10.00, 'STC'),
    new VipBus('GT-9910-25', 32, 15.00, 'OA Travel', true),
];

$distanceKm = 20.0;

foreach ($fleet as $vehicle) {
    echo $vehicle->getDetails() . PHP_EOL;
    echo sprintf('Fare for %.1f km: GHS %.2f', $distanceKm, $vehicle->calculateFare($distanceKm)) . PHP_EOL;
    echo '---' . PHP_EOL;
}

try {
    new Trotro('GR-0000-00', 0, 3.00, 'Tema Station');
} catch (InvalidArgumentException $e) {
    echo 'Caught invalid capacity: ' . $e->getMessage() . PHP_EOL;
}