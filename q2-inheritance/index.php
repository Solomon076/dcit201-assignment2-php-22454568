<?php
declare(strict_types=1);
// Name: Solomon Mawuli Otsyina | Student ID: 22454568 | Question 2 (Inheritance)

require_once __DIR__ . '/Products.php';

$today = '2026-01-15';

$rice  = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk  = new FoodItem('Fresh Milk 1L', 15.50, 'FD-002', '2026-01-01');
$mouse = new ElectronicItem('Wireless Mouse', 95.00, 'EL-010', 12);
$phone = new SmartPhone('Galaxy A15', 2500.00, 'EL-100', 24, 128);

echo "=== Summaries ===" . PHP_EOL;
foreach ([$rice, $milk, $mouse, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

echo PHP_EOL . "=== Expiry check (today = $today) ===" . PHP_EOL;
echo "Rice expired? " . ($rice->isExpired($today) ? 'yes' : 'no') . PHP_EOL;
echo "Milk expired? " . ($milk->isExpired($today) ? 'yes' : 'no') . PHP_EOL;

echo PHP_EOL . "=== Discount on phone (10%) ===" . PHP_EOL;
echo "Before: " . $phone->getSummary() . PHP_EOL;
$phone->applyDiscount(10);
echo "After:  " . $phone->getSummary() . PHP_EOL;

echo PHP_EOL . "=== Is a SmartPhone a Product? ===" . PHP_EOL;
echo "\$phone instanceof Product:        " . ($phone instanceof Product ? 'true' : 'false') . PHP_EOL;
echo "\$phone instanceof ElectronicItem: " . ($phone instanceof ElectronicItem ? 'true' : 'false') . PHP_EOL;
echo "\$phone instanceof FoodItem:       " . ($phone instanceof FoodItem ? 'true' : 'false') . PHP_EOL;
echo "get_parent_class(\$phone):          " . get_parent_class($phone) . PHP_EOL;
echo "get_parent_class(ElectronicItem):  " . get_parent_class(get_parent_class($phone)) . PHP_EOL;

echo PHP_EOL . "=== Access from subclass ===" . PHP_EOL;
echo $phone->describeAccess() . PHP_EOL;

echo PHP_EOL . "=== Invalid discount ===" . PHP_EOL;
try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . PHP_EOL;
}