<?php

declare(strict_types=1);

require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'checkout.php';

$payments = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111222233334444'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.0;
$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, $amount) . PHP_EOL;
    $totalFees += $payment->getFee($amount);
}

echo sprintf('Total fees: GHS %.2f', $totalFees) . PHP_EOL;

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo 'Invalid mobile money error: ' . $e->getMessage() . PHP_EOL;
}