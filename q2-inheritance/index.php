<?php
declare(strict_types=1);

// Name: Bernice Ganyo
// Student ID: 22444849
// Question 2: Inheritance

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "CAMPUS SHOP PRODUCTS\n";
echo "====================\n\n";

// FOOD ITEMS
echo "FOOD ITEMS\n";

$food1 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-10-15");
$food2 = new FoodItem("Milk Powder", 85.00, "FD-002", "2027-12-31");

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";

echo "Rice expired: ";
var_export($food1->isExpired("2026-12-28"));
echo "\n";

echo "Milk expired: ";
var_export($food2->isExpired("2026-12-28"));
echo "\n\n";

// ELECTRONIC ITEM
echo "ELECTRONIC ITEM\n";

$electronic = new ElectronicItem("Laptop", 4500.00, "EL-001", 24);
echo $electronic->getSummary() . "\n\n";

// SMARTPHONE
echo "SMARTPHONE\n";

$phone = new SmartPhone("Samsung Galaxy", 3500.00, "SP-001", 12, 256);
echo $phone->getSummary() . "\n";

// APPLY DISCOUNT
echo "\nAFTER DISCOUNT\n";

$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";

// INHERITANCE TESTS
echo "\nINHERITANCE TESTS\n";

echo "SmartPhone is a Product: ";
var_export($phone instanceof Product);
echo "\n";

echo "Parent class of SmartPhone: ";
echo get_parent_class($phone) . "\n";

echo "Parent class of ElectronicItem: ";
echo get_parent_class(ElectronicItem::class) . "\n";
