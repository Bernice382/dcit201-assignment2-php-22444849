<?php
declare(strict_types=1);

// Name: Bernice Ganyo
// Student ID: 22444849
// Question 3: Polymorphism

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'Checkout.php';

echo "PAYMENT CHECKOUT SYSTEM\n";
echo "=======================\n\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . "\n";
    $totalFees += $payment->getFee(200.00);
}

echo "TOTAL FEES\n";
echo "==========\n";
echo "GHS " . number_format($totalFees, 2) . "\n\n";

echo "INVALID MOBILE MONEY TEST\n";
echo "=========================\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $error) {
    echo "Rejected: " . $error->getMessage() . "\n";
}
