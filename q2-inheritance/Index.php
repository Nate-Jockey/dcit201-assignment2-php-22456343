<?php

require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";

echo "<h2>Campus Shop Products</h2>";

// Creating food items
$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2026-01-15"
);

$food2 = new FoodItem(
    "Milk Powder",
    85.00,
    "FD-002",
    "2027-12-31"
);

// Creating an electronic item
$electronic = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "EL-001",
    24
);

// Creating a smartphone
$phone = new SmartPhone(
    "Samsung Galaxy S25",
    6500.00,
    "SP-001",
    12,
    256
);

// Printing summaries
echo "<h3>Food Items</h3>";

echo $food1->getSummary() . "<br>";
echo $food2->getSummary() . "<br>";

echo "<h3>Expiry Checks</h3>";

$today = "2026-12-29";

echo "Jasmine Rice expired: ";
echo $food1->isExpired($today) ? "Yes" : "No";

echo "<br>Milk Powder expired: ";
echo $food2->isExpired($today) ? "Yes" : "No";

echo "<h3>Electronic Item</h3>";

echo $electronic->getSummary();

echo "<h3>Smartphone</h3>";

echo $phone->getSummary();

// Applying discount
echo "<h3>After 10% Discount</h3>";

$phone->applyDiscount(10);

echo $phone->getSummary();

echo "<h3>Inheritance Tests</h3>";

// instanceof tests
echo "Is Smartphone an ElectronicItem? ";

var_dump($phone instanceof ElectronicItem);

echo "<br>Is Smartphone a Product? ";

var_dump($phone instanceof Product);

// get_parent_class()
echo "<br>Direct parent class: ";

echo get_parent_class($phone);

echo "<br>Grandparent class: ";

echo get_parent_class(get_parent_class($phone));