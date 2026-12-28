<?php

declare(strict_types=1);

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$today = '2026-12-28';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25.00, 'FD-002', '2026-11-01');
$tv = new ElectronicItem('LED TV 43"', 3200.00, 'EL-101', 24);
$phone = new SmartPhone('Pixel 9', 6500.00, 'PH-201', 12, 256);

echo $rice->getSummary() . PHP_EOL;
echo $milk->getSummary() . PHP_EOL;
echo $tv->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

var_dump($rice->isExpired($today)); // false
var_dump($milk->isExpired($today)); // true

$phone->applyDiscount(10);
echo 'After discount: ' . $phone->getSummary() . PHP_EOL;

var_dump($phone instanceof Product); // true
var_dump(get_parent_class($phone)); // 'ElectronicItem'