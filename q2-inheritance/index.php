<?php

// Senanu Yao Folikumah
// 22490587
// Question 2: Inheritance

declare(strict_types=1);
require_once "Product.php";
require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";

$cookie = new FoodItem("Chocolate chip cookies", 10.00, "MUN-CCK-23431", "2027-10-30");
$malt = new FoodItem("Beta Malt", 13.00, "BM-1245", "2026-12-17");
$printer = new ElectronicItem("HP LaserJet", 560, "P1006-HP", 24);
$phone = new SmartPhone("Samsung A14", 1850, "SMA14-56899", 12, 128);

echo $cookie->getSummary() . "\n";
echo $malt->getSummary() . "\n";
echo $printer->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo "Cookie expired: " . var_export($cookie->isExpired("2026-12-27"), true) . "\n";
echo "Malt expired: " . var_export($malt->isExpired("2026-12-27"), true) . "\n";

$phone->applyDiscount(10);
echo "10% Discount on phone: " . $phone->getSummary() . "\n\n";

echo "SmartPhone is a Product: " . var_export($phone instanceof ElectronicItem, true) . "\n";
echo "Parent of SmartPhone: " .  get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " .  get_parent_class($printer);