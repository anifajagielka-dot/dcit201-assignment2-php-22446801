<?php
declare(strict_types=1);
// Jefferson Hammond | 22446801 | Question 2: Inheritance

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$expiredFood = new FoodItem('Whole Milk 1L', 25.00, 'FD-001', '2026-12-01');
$freshFood = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-002', '2027-06-30');
$blender = new ElectronicItem('Binatone Blender', 350.00, 'EL-010', 12);
$phone = new SmartPhone('Samsung Galaxy A55', 4500.00, 'SP-101', 24, 256);

echo $expiredFood->getSummary() . "\n";
echo "Expired on 2026-12-27? " . ($expiredFood->isExpired('2026-12-27') ? 'Yes' : 'No') . "\n\n";

echo $freshFood->getSummary() . "\n";
echo "Expired on 2026-12-27? " . ($freshFood->isExpired('2026-12-27') ? 'Yes' : 'No') . "\n\n";

echo $blender->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo "Applying 10% discount to phone...\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n\n";

echo "Is SmartPhone an instance of Product? " . ($phone instanceof Product ? 'Yes' : 'No') . "\n";
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . "\n";