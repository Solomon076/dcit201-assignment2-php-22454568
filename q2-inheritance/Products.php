<?php
declare(strict_types=1);
// Name: Solomon Mawuli Otsyina | Student ID: 22454568 | Question 2 (Inheritance)

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku,
    ) {}

    // final: subclasses may not override these
    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    // NOT final: subclasses must be able to extend the summary
    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price);
    }

    // Lives only here; subclasses inherit it
    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be between 0 and 100.');
        }
        $this->price = round($this->price * (1 - $percent / 100), 2);
    }
}

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate, // Y-m-d
    ) {
        parent::__construct($name, $price, $sku);
        self::assertDate($expiryDate);
    }

    public function isExpired(string $today): bool
    {
        self::assertDate($today);
        // Y-m-d strings compare correctly in alphabetical order
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " - Expires: {$this->expiryDate}";
    }

    private static function assertDate(string $date): void
    {
        $d = DateTimeImmutable::createFromFormat('Y-m-d', $date);
        if ($d === false || $d->format('Y-m-d') !== $date) {
            throw new InvalidArgumentException("Date must be in Y-m-d format: $date");
        }
    }
}

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths,
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " - Warranty: {$this->warrantyMonths} months";
    }
}

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb,
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " - Storage: {$this->storageGb}GB";
    }

    // Shows what a subclass CAN access: protected $name works, private $sku doesn't.
    public function describeAccess(): string
    {
        return "name via \$this->name = {$this->name}; sku via getSku() = {$this->getSku()}";
    }
}