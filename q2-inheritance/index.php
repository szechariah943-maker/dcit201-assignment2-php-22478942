<?php
declare(strict_types=1);

// Name: Zechariah Samuel Egyei | Student ID: 22478942 | Question 2

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-28';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-15');
$milk = new FoodItem('Fresh Milk 1L', 28.00, 'FD-002', '2026-10-01');
$lamp = new ElectronicItem('Desk Lamp', 180.00, 'EL-101', 12);
$phone = new SmartPhone('Galaxy A55', 3400.00, 'PH-201', 24, 256);

foreach ([$rice, $milk, $lamp, $phone] as $item) {
    echo $item->getSummary() . PHP_EOL;
}

echo 'Rice expired on ' . $today . ': ' . ($rice->isExpired($today) ? 'true' : 'false') . PHP_EOL;
echo 'Milk expired on ' . $today . ': ' . ($milk->isExpired($today) ? 'true' : 'false') . PHP_EOL;

$phone->applyDiscount(10.0);
echo 'Phone after 10% discount: ' . $phone->getSummary() . PHP_EOL;

echo 'SmartPhone instanceof Product: ' . ($phone instanceof Product ? 'true' : 'false') . PHP_EOL;
echo 'SmartPhone parent class: ' . get_parent_class($phone) . PHP_EOL;