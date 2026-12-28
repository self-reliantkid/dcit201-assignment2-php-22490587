<?php

// Senanu Yao Folikumah
// 22490587
// Question 3: Polymorphism

declare(strict_types=1);
require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";
require_once "checkout.php";

$telecel = new MobileMoney(Network::Telecel, "0205679990");
$visa = new CardPayment("5467123456789012");
$cash = new CashPayment();
$ecobank = new BankTransfer("Ecobank Ghana");

$paymentMethods = [$telecel, $visa, $cash, $ecobank];
$totalFees = 0;

foreach ($paymentMethods as $method) {
    $totalFees += $method->getFee(200);
    echo checkout($method, 200) . "\n";
}

echo "Total Fees: GHS " . number_format($totalFees, 2) . "\n";

try {
    $mtn = new MobileMoney(Network::MTN, "0246789");
} catch (InvalidArgumentException $e) {
    echo "Invalid number: " . $e->getMessage() . "\n";
}