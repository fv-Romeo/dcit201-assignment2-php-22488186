<?php
declare(strict_types=1);

// Fafanyo Romeo Vuvla 22488186 q2-inheritance

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "CAMPUS SHOP PRODUCTS\n";
echo "--------------------\n";

// Two food items
$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2026-01-15"
);

$food2 = new FoodItem(
    "Milo 500g",
    45.00,
    "FD-002",
    "2027-06-20"
);

// Electronic item
$electronic = new ElectronicItem(
    "HP Wireless Mouse",
    85.00,
    "EL-001",
    12
);

// Smartphone
$phone = new SmartPhone(
    "Samsung Galaxy A15",
    1500.00,
    "PH-001",
    24,
    128
);

// Print summaries
echo "\nPRODUCT SUMMARIES\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Check expiry dates
echo "\nEXPIRY CHECKS\n";

echo "Rice expired: ";
var_dump($food1->isExpired("2026-12-28"));

echo "Milo expired: ";
var_dump($food2->isExpired("2026-12-28"));

// Apply discount to phone
echo "\nPHONE AFTER 10% DISCOUNT\n";

$phone->applyDiscount(10);

echo $phone->getSummary() . "\n";

// Check inheritance
echo "\nINHERITANCE CHECKS\n";

var_dump($phone instanceof Product);

echo "Parent class: " . get_parent_class($phone) . "\n";

echo "Is Smartphone a Product? ";

var_dump(is_subclass_of($phone, Product::class));
