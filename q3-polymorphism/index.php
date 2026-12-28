<?php
declare(strict_types=1);
// Name: Solomon Mawuli Otsyina | Student ID: 22454568 | Question 3 (Polymorphism)

require_once __DIR__ . '/Payments.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111 1111 1111 1234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

echo "=== Checkout for GHS 200 ===" . PHP_EOL;
$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, 200.0) . PHP_EOL;
    $totalFees += $method->getFee(200.0);
}
echo PHP_EOL . sprintf('Total of all fees: GHS %.2f', $totalFees) . PHP_EOL;

echo PHP_EOL . "=== Invalid mobile money numbers ===" . PHP_EOL;
foreach (['12345', '1241234567', '024123456a', '02412345678'] as $bad) {
    try {
        new MobileMoney(Network::Telecel, $bad);
        echo "Accepted (unexpected): $bad" . PHP_EOL;
    } catch (InvalidArgumentException $e) {
        echo "Rejected '$bad': " . $e->getMessage() . PHP_EOL;
    }
}

echo PHP_EOL . "=== Bonus: new payment type, checkout() unchanged ===" . PHP_EOL;
$voucher = new class implements PaymentMethod {
    public function getName(): string { return 'Gift Voucher'; }
    public function getFee(float $amount): float { return 0.0; }
};
echo checkout($voucher, 200.0) . PHP_EOL;
