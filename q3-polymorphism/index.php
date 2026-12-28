<?php
declare(strict_types=1);

// Fafanyo Romeo Vuvla 22488186 q3-polymorphism

require_once 'Network.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'functions.php';

echo "CAMPUS SHOP CHECKOUT\n";
echo "--------------------\n";

// Create payment methods
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.00;
$totalFees = 0.0;

// Process payments
foreach ($payments as $payment) {

    echo checkout($payment, $amount) . "\n";

    $totalFees += $payment->getFee($amount);
}

echo "\nTOTAL FEES: GHS "
    . number_format($totalFees, 2) . "\n";

// Test invalid mobile money number
echo "\nTESTING INVALID MOBILE MONEY NUMBER\n";

try {
    $invalidPayment = new MobileMoney(
        Network::MTN,
        "12345"
    );

} catch (InvalidArgumentException $e) {

    echo "Error: " . $e->getMessage() . "\n";
}
