<?php
declare(strict_types=1);
// Name: Solomon Mawuli Otsyina | Student ID: 22454568 | Question 3 (Polymorphism)

enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone,
    ) {
        // 10 digits, first digit 0
        if (!preg_match('/^0\d{9}\z/', $phone)) {
            throw new InvalidArgumentException('Phone must be 10 digits starting with 0.');
        }
    }

    public function getName(): string
    {
        return sprintf('Mobile Money (%s %s)', $this->network->value, $this->phone);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}

class CardPayment implements PaymentMethod
{
    private string $cardNumber;

    public function __construct(string $cardNumber)
    {
        $digits = str_replace(' ', '', $cardNumber);
        if (!preg_match('/^\d{13,19}\z/', $digits)) {
            throw new InvalidArgumentException('Card number must have 13 to 19 digits.');
        }
        $this->cardNumber = $digits;
    }

    public function getName(): string
    {
        return 'Card ending ' . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName) {}

    public function getName(): string
    {
        return "Bank Transfer ({$this->bankName})";
    }

    public function getFee(float $amount): float
    {
        return 3.50; // flat fee
    }
}

// No if / switch / instanceof: the object decides its own name and fee.
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        'Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}