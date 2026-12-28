<?php
declare(strict_types=1);

// Clement Boateng, 22459812, Question 2

require_once __DIR__ . "/FoodItem.php";
require_once __DIR__ . "/SmartPhone.php";




$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk', 18.50, 'FD-002', '2026-11-30');
$kettle = new ElectronicItem('Electric Kettle', 150, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000, 'SP-001', 12, 128);

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $kettle->getSummary() . "\n";
echo $phone->getSummary() . "\n";


if ($rice->isExpired('2026-12-28')) {
    echo "Rice is expired\n";
} else {
    echo "Rice is not expired\n";
}

if ($milk->isExpired('2026-12-28')) {
    echo "Milk is expired\n";
} else {
    echo "Milk is not expired\n";
}


$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";


if ($phone instanceof Product) {
    echo "SmartPhone is a Product\n";
} else {
    echo "SmartPhone is not a Product\n";
}

echo get_parent_class($phone) . "\n";   
echo get_parent_class($kettle) . "\n";  